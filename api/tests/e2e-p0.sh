#!/usr/bin/env bash
# E2E for the ERP P0 transactional core loop:
# partner -> sale order -> confirm -> picking -> validate -> stock/invoice -> post invoice
# and the purchase side: purchase order -> confirm -> incoming picking -> validate.
# Usage: BASE=http://127.0.0.1:1280 api/tests/e2e-p0.sh
set -u
BASE=${BASE:-http://127.0.0.1:1270}
JAR=$(mktemp); OUT=$(mktemp); trap 'rm -f "$JAR" "$OUT"' EXIT
fail=0

check() { # name expected actual
  if [ "$2" = "$3" ]; then echo "ok   $1 ($3)"; else echo "FAIL $1 (want $2 got $3)"; fail=1; fi
}
jget() { # json-field json-text
  printf '%s' "$2" | php -r '$j=json_decode(stream_get_contents(STDIN),true); $v=$j; foreach(explode(".",$argv[1]) as $k){ $v=$v[$k]??null; } if(is_array($v)){echo json_encode($v);}else{echo $v;}' "$1"
}

curl -s -c "$JAR" "$BASE/site/login" -o "$OUT"
CSRF=$(grep -o 'csrf-token" content="[^"]*"' "$OUT" | head -1 | sed 's/.*content="//;s/"//')
curl -s -o /dev/null -b "$JAR" -c "$JAR" -X POST "$BASE/api/authentic/session" -H 'Content-Type: application/json' -H "X-CSRF-Token: $CSRF" -d '{"username":"admin","password":"admin"}'
curl -s -b "$JAR" -c "$JAR" "$BASE/" -o "$OUT"
CSRF=$(grep -o 'csrf-token" content="[^"]*"' "$OUT" | head -1 | sed 's/.*content="//;s/"//')

api() { curl -s -b "$JAR" -c "$JAR" -X "$1" "$BASE$2" -H "Content-Type: application/json" -H "X-CSRF-Token: $CSRF" ${3:+-d "$3"} "${@:4}"; }
code() { api "$@" -o /dev/null -w "%{http_code}"; }

# --- partner ---
check "create partner" 201 "$(code POST /api/partner '{"display_name":"E2E客戶","vat":"12345678","customer_rank":1,"supplier_rank":1,"phone":"02-1234567"}')"
PJ=$(api GET /api/partner/all)
PUUID=$(jget uuid "$(printf '%s' "$PJ" | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")==="E2E客戶"){ echo json_encode($p); break; } }')")
check "partner listed" "E2E客戶" "$(jget display_name "$(printf '%s' "$PJ" | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["vat"]??"")==="12345678"){ echo json_encode($p); break; } }')")"

# --- product ---
PNAME="E2EP$((RANDOM % 100000))"
check "create product" 201 "$(code POST /api/product "{\"display_name\":\"$PNAME\",\"cost_value\":100,\"sell_value\":200,\"remain_amount\":10,\"default_code\":\"$PNAME\",\"type\":\"product\"}")"
PROD=$(api GET /api/product/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")===$argv[1]){ echo json_encode($p); break; } }' "$PNAME")
PRODUUID=$(jget uuid "$PROD")

# --- crm lead ---
check "create lead" 201 "$(code POST /api/crm "{\"display_name\":\"E2E商機\",\"partner_uuid\":\"$PUUID\",\"stage\":\"new\",\"probability\":50,\"expected_revenue\":5000}")"

# --- sale order -> confirm -> picking -> validate -> invoice ---
check "create sale order" 201 "$(code POST /api/sale "{\"partner_uuid\":\"$PUUID\",\"lines\":[{\"product_uuid\":\"$PRODUUID\",\"qty\":3,\"price_unit\":200,\"tax_rate\":5}]}")"
SO=$(api GET /api/sale/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $o){ if(($o["state"]??"")==="draft"){ echo json_encode($o); break; } }')
SOUUID=$(jget uuid "$SO")
check "SO total (600+30)" 630 "$(jget amount_total "$SO")"
check "confirm SO" 200 "$(code POST /api/sale/confirm "{\"uuid\":\"$SOUUID\"}")"
SO2=$(api GET "/api/sale?uuid=$SOUUID")
check "SO state=sale" sale "$(jget state "$SO2")"
PICKUUID=$(jget picking_uuid "$SO2")
check "picking created" 36 "${#PICKUUID}"
INVUUID=$(jget invoice_uuid "$SO2")
check "draft invoice created" 36 "${#INVUUID}"
check "validate picking" 200 "$(code POST /api/stock/validate "{\"uuid\":\"$PICKUUID\"}")"
PROD2=$(api GET "/api/product?uuid=$PRODUUID")
check "stock 10-3=7" 7 "$(jget remain_amount "$PROD2")"
check "post invoice" 200 "$(code POST /api/account/post "{\"uuid\":\"$INVUUID\"}")"
INV=$(api GET "/api/account?uuid=$INVUUID")
check "invoice posted" posted "$(jget state "$INV")"
check "invoice tw_tax_id" 12345678 "$(jget tw_tax_id "$INV")"

# --- purchase order -> confirm -> incoming picking -> validate ---
check "create PO" 201 "$(code POST /api/purchase "{\"partner_uuid\":\"$PUUID\",\"lines\":[{\"product_uuid\":\"$PRODUUID\",\"qty\":5,\"price_unit\":100,\"tax_rate\":5}]}")"
PO=$(api GET /api/purchase/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$o=$j as $o){ if(($o["state"]??"")==="draft"){ echo json_encode($o); break; } }')
POUUID=$(jget uuid "$PO")
check "confirm PO" 200 "$(code POST /api/purchase/confirm "{\"uuid\":\"$POUUID\"}")"
PO2=$(api GET "/api/purchase?uuid=$POUUID")
PPICK=$(jget picking_uuid "$PO2")
check "PO picking created" 36 "${#PPICK}"
check "validate incoming picking" 200 "$(code POST /api/stock/validate "{\"uuid\":\"$PPICK\"}")"
PROD3=$(api GET "/api/product?uuid=$PRODUUID")
check "stock 7+5=12" 12 "$(jget remain_amount "$PROD3")"

# --- pages render ---
for pg in partner crm sale purchase stock account; do
  check "page /$pg" 200 "$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR" "$BASE/$pg")"
done

exit $fail
