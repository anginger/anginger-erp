#!/usr/bin/env bash
# E2E for the remaining ERP P1/P2 modules: recruit/applicant,
# mailing (send), shop (cart->checkout->SO), plm, marketing.
# Usage: BASE=http://127.0.0.1:1280 api/tests/e2e-p2.sh
set -u
BASE=${BASE:-http://127.0.0.1:1270}
JAR=$(mktemp); OUT=$(mktemp); trap 'rm -f "$JAR" "$OUT"' EXIT
fail=0
check() { if [ "$2" = "$3" ]; then echo "ok   $1 ($3)"; else echo "FAIL $1 (want $2 got $3)"; fail=1; fi; }
jget() { printf '%s' "$2" | php -r '$j=json_decode(stream_get_contents(STDIN),true); $v=$j; foreach(explode(".",$argv[1]) as $k){ $v=$v[$k]??null; } if(is_array($v)){echo json_encode($v);}else{echo $v;}' "$1"; }

curl -s -c "$JAR" "$BASE/site/login" -o "$OUT"
CSRF=$(grep -o 'csrf-token" content="[^"]*"' "$OUT" | head -1 | sed 's/.*content="//;s/"//')
curl -s -o /dev/null -b "$JAR" -c "$JAR" -X POST "$BASE/api/authentic/session" -H 'Content-Type: application/json' -H "X-CSRF-Token: $CSRF" -d '{"username":"admin","password":"admin"}'
curl -s -b "$JAR" -c "$JAR" "$BASE/" -o "$OUT"
CSRF=$(grep -o 'csrf-token" content="[^"]*"' "$OUT" | head -1 | sed 's/.*content="//;s/"//')
api() { local m="$1" u="$2" d=""; shift 2; if [ $# -ge 1 ] && [ "${1#-*}" = "$1" ]; then d="$1"; shift; fi; curl -s -b "$JAR" -c "$JAR" -X "$m" "$BASE$u" -H "Content-Type: application/json" -H "X-CSRF-Token: $CSRF" ${d:+-d "$d"} "$@"; }
code() { api "$@" -o /dev/null -w "%{http_code}"; }

R=$((RANDOM % 100000))

check "create job" 201 "$(code POST /api/recruit "{\"display_name\":\"工程師$R\",\"department\":\"研發\",\"seats\":2}")"
JOB=$(api GET /api/recruit/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $x){ if(($x["display_name"]??"")===$argv[1]){ echo $x["_id"]; break; } }' "工程師$R")
check "create applicant" 201 "$(code POST /api/applicant "{\"job_id\":$JOB,\"display_name\":\"應徵者$R\",\"email\":\"a$R@t.local\",\"stage\":\"new\"}")"

check "create mailing" 201 "$(code POST /api/mailing "{\"display_name\":\"電子報$R\",\"subject\":\"本週主題\",\"body\":\"...\"}")"
MC=$(api GET /api/mailing/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $c){ if(($c["display_name"]??"")===$argv[1]){ echo json_encode($c); break; } }' "電子報$R")
MCUUID=$(jget uuid "$MC")
check "add recipient" 201 "$(code POST /api/mailing/recipients "{\"campaign_uuid\":\"$MCUUID\",\"email\":\"c$R@t.local\"}")"
check "send mailing" 200 "$(code POST /api/mailing/send "{\"uuid\":\"$MCUUID\"}")"
check "mailing sent_count=1" 1 "$(jget sent_count "$(api GET "/api/mailing?uuid=$MCUUID")")"

check "create plm eco" 201 "$(code POST /api/plm "{\"display_name\":\"ECO$R\",\"state\":\"draft\"}")"
check "create marketing" 201 "$(code POST /api/marketing "{\"display_name\":\"活動$R\",\"channel\":\"email\",\"budget\":5000}")"

# shop: cart -> checkout -> sale order
check "create partner" 201 "$(code POST /api/partner "{\"display_name\":\"商城客戶$R\",\"customer_rank\":1}")"
PUUID=$(api GET /api/partner/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")===$argv[1]){ echo $p["uuid"]; break; } }' "商城客戶$R")
check "create product" 201 "$(code POST /api/product "{\"display_name\":\"商城商品$R\",\"cost_value\":10,\"sell_value\":99,\"remain_amount\":50}")"
PRODUUID=$(api GET /api/product/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")===$argv[1]){ echo $p["uuid"]; break; } }' "商城商品$R")
check "cart-add" 200 "$(code POST /api/shop/cart-add "{\"product_uuid\":\"$PRODUUID\",\"qty\":2}")"
check "checkout" 201 "$(code POST /api/shop/checkout "{\"partner_uuid\":\"$PUUID\"}")"
SO=$(api GET /api/sale/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach(array_reverse((array)$j) as $o){ if(($o["partner_uuid"]??"")===$argv[1] && ($o["state"]??"")==="sent"){ echo json_encode($o); break; } }' "$PUUID")
check "shop SO total (198+10)" 208 "$(jget amount_total "$SO")"

# pages
for pg in recruit applicant mailing shop plm marketing; do
  check "page /$pg" 200 "$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR" "$BASE/$pg")"
done

exit $fail
