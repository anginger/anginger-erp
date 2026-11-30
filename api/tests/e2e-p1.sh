#!/usr/bin/env bash
# E2E for the ERP P1/P2 business modules.
# Usage: BASE=http://127.0.0.1:1280 api/tests/e2e-p1.sh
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
PNAME="P1P$R"

# setup: partner + product with default_code for barcode
check "create partner" 201 "$(code POST /api/partner "{\"display_name\":\"P1客戶$R\",\"customer_rank\":1,\"supplier_rank\":1,\"vat\":\"9999$R\"}")"
PUUID=$(api GET /api/partner/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")===$argv[1]){ echo $p["uuid"]; break; } }' "P1客戶$R")
check "create product" 201 "$(code POST /api/product "{\"display_name\":\"$PNAME\",\"cost_value\":50,\"sell_value\":100,\"remain_amount\":20,\"default_code\":\"BC$R\"}")"
PRODUUID=$(api GET /api/product/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")===$argv[1]){ echo $p["uuid"]; break; } }' "$PNAME")

# barcode lookup
check "barcode lookup hit" 200 "$(code GET "/api/barcode/lookup?code=BC$R")"
check "barcode lookup miss" 404 "$(code GET "/api/barcode/lookup?code=NOPE$R")"

# hr / leave flow
check "create employee" 201 "$(code POST /api/hr "{\"display_name\":\"員工$R\",\"department\":\"業務部\",\"job_title\":\"專員\"}")"
EMP=$(api GET /api/hr/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $e){ if(($e["display_name"]??"")===$argv[1]){ echo json_encode($e); break; } }' "員工$R")
EMPUUID=$(jget uuid "$EMP")
check "create leave" 201 "$(code POST /api/leave "{\"employee_uuid\":\"$EMPUUID\",\"leave_type\":\"annual\",\"start_time\":1000,\"end_time\":2000,\"days\":1}")"
LV=$(api GET /api/leave/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $l){ if(($l["employee_uuid"]??"")===$argv[1]){ echo json_encode($l); break; } }' "$EMPUUID")
LVUUID=$(jget uuid "$LV")
check "approve leave" 200 "$(code POST /api/leave/approve "{\"uuid\":\"$LVUUID\"}")"
check "leave approved" approved "$(jget state "$(api GET "/api/leave?uuid=$LVUUID")")"

# expense flow
check "create expense" 201 "$(code POST /api/expense "{\"employee_uuid\":\"$EMPUUID\",\"display_name\":\"差旅$R\",\"amount\":1500,\"expense_date\":1000}")"
EX=$(api GET /api/expense/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $e){ if(($e["display_name"]??"")===$argv[1]){ echo json_encode($e); break; } }' "差旅$R")
EXUUID=$(jget uuid "$EX")
check "submit expense" 200 "$(code POST /api/expense/submit "{\"uuid\":\"$EXUUID\"}")"
check "approve expense" 200 "$(code POST /api/expense/approve "{\"uuid\":\"$EXUUID\"}")"

# project + task + timesheet
check "create project" 201 "$(code POST /api/projects "{\"display_name\":\"專案$R\",\"partner_uuid\":\"$PUUID\"}")"
PRJ=$(api GET /api/projects/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")===$argv[1]){ echo json_encode($p); break; } }' "專案$R")
PRJUUID=$(jget uuid "$PRJ")
check "create task" 201 "$(code POST /api/project "{\"project_uuid\":\"$PRJUUID\",\"display_name\":\"任務$R\",\"stage\":\"todo\"}")"
TASK=$(api GET /api/project/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $t){ if(($t["display_name"]??"")===$argv[1]){ echo json_encode($t); break; } }' "任務$R")
TASKUUID=$(jget uuid "$TASK")
check "create timesheet" 201 "$(code POST /api/timesheet "{\"task_uuid\":\"$TASKUUID\",\"employee_uuid\":\"$EMPUUID\",\"display_name\":\"開發\",\"hours\":3,\"work_date\":1000}")"

# discuss
check "create channel" 201 "$(code POST /api/discuss "{\"display_name\":\"#general$R\"}")"
CH=$(api GET /api/discuss/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $c){ if(($c["display_name"]??"")===$argv[1]){ echo $c["_id"]; break; } }' "#general$R")
check "post message" 201 "$(code POST /api/discuss/post "{\"channel_id\":$CH,\"body\":\"hello$R\"}")"
check "list messages" 1 "$(api GET "/api/discuss/messages?channel_id=$CH" | php -r '$j=json_decode(stream_get_contents(STDIN),true); echo count((array)$j);')"

# calendar / event / survey
check "create calendar event" 201 "$(code POST /api/calendar "{\"display_name\":\"會議$R\",\"start_time\":1000,\"end_time\":2000}")"
check "create event" 201 "$(code POST /api/event "{\"display_name\":\"說明會$R\",\"date_begin\":1000,\"date_end\":2000,\"seats_max\":2}")"
EV=$(api GET /api/event/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $e){ if(($e["display_name"]??"")===$argv[1]){ echo json_encode($e); break; } }' "說明會$R")
EVUUID=$(jget uuid "$EV")
check "register event" 201 "$(code POST /api/event/register "{\"event_uuid\":\"$EVUUID\",\"display_name\":\"訪客$R\",\"email\":\"v$R@test.local\"}")"
check "seats_taken=1" 1 "$(jget seats_taken "$(api GET "/api/event?uuid=$EVUUID")")"
check "create survey" 201 "$(code POST /api/survey "{\"display_name\":\"問卷$R\"}")"
SV=$(api GET /api/survey/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $s){ if(($s["display_name"]??"")===$argv[1]){ echo json_encode($s); break; } }' "問卷$R")
SVUUID=$(jget uuid "$SV")
check "add question" 201 "$(code POST /api/survey/questions "{\"survey_uuid\":\"$SVUUID\",\"display_name\":\"滿意度？\",\"q_type\":\"choice\",\"options\":\"1,2,3,4,5\"}")"
check "submit answer" 201 "$(code POST /api/survey/answer "{\"survey_uuid\":\"$SVUUID\",\"answers\":{\"q1\":\"5\"}}")"

# lunch / maintenance / quality / delivery
check "create lunch order" 201 "$(code POST /api/lunch "{\"product_uuid\":\"$PRODUUID\",\"qty\":1,\"price\":80,\"order_date\":1000}")"
check "create maintenance" 201 "$(code POST /api/maintenance "{\"display_name\":\"保養$R\",\"equipment\":\"冷氣機\"}")"
check "create quality check" 201 "$(code POST /api/quality "{\"product_uuid\":\"$PRODUUID\",\"display_name\":\"$PNAME\",\"result\":\"pass\"}")"
check "delivery carriers seeded" 3 "$(api GET /api/delivery/all | php -r 'echo count((array)json_decode(stream_get_contents(STDIN),true));')"

# POS flow: session -> order -> pay -> picking + posted invoice
check "open POS session" 200 "$(code POST /api/pos/session '{}')"
check "create POS order" 201 "$(code POST /api/pos/order "{\"session_uuid\":\"$(api GET /api/pos/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); echo $j["session"]["uuid"] ?? "";')\",\"lines\":[{\"product_uuid\":\"$PRODUUID\",\"qty\":2,\"price_unit\":100}]}")"
PO=$(api GET /api/pos/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j["orders"] as $o){ if(($o["state"]??"")==="draft"){ echo json_encode($o); break; } }')
POUUID=$(jget uuid "$PO")
check "POS total (200+10)" 210 "$(jget amount_total "$PO")"
check "pay POS order" 200 "$(code POST /api/pos/pay "{\"uuid\":\"$POUUID\"}")"
PO2=$(api GET /api/pos/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j["orders"] as $o){ if(($o["uuid"]??"")===$argv[1]){ echo json_encode($o); break; } }' "$POUUID")
check "POS order paid" paid "$(jget state "$PO2")"
PICKUUID2=$(jget picking_uuid "$PO2")
check "POS picking uuid" 36 "${#PICKUUID2}"
check "validate POS picking" 200 "$(code POST /api/stock/validate "{\"uuid\":\"$PICKUUID2\"}")"
check "stock 20-2=18" 18 "$(jget remain_amount "$(api GET "/api/product?uuid=$PRODUUID")")"
INV2UUID=$(jget invoice_uuid "$PO2")
check "POS invoice posted+paid" posted "$(jget state "$(api GET "/api/account?uuid=$INV2UUID")")"

# MRP flow: bom -> work order -> produce (component -2, finished +1)
check "create component product" 201 "$(code POST /api/product "{\"display_name\":\"原料$R\",\"cost_value\":10,\"sell_value\":0,\"remain_amount\":10}")"
CPUUID=$(api GET /api/product/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["display_name"]??"")===$argv[1]){ echo $p["uuid"]; break; } }' "原料$R")
check "create BOM" 201 "$(code POST /api/mrp/bom "{\"display_name\":\"BOM$R\",\"product_uuid\":\"$PRODUUID\",\"qty\":1,\"lines\":[{\"product_uuid\":\"$CPUUID\",\"qty\":2}]}")"
BOM=$(api GET /api/mrp/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j["boms"] as $b){ if(($b["display_name"]??"")===$argv[1]){ echo json_encode($b); break; } }' "BOM$R")
BOMUUID=$(jget uuid "$BOM")
check "create work order" 201 "$(code POST /api/mrp/workorder "{\"bom_uuid\":\"$BOMUUID\",\"qty\":1}")"
WO=$(api GET /api/mrp/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach(array_reverse((array)$j["work_orders"]) as $w){ if(($w["bom_uuid"]??"")===$argv[1]){ echo json_encode($w); break; } }' "$BOMUUID")
WOUUID=$(jget uuid "$WO")
check "produce" 200 "$(code POST /api/mrp/produce "{\"uuid\":\"$WOUUID\"}")"
check "component 10-2=8" 8 "$(jget remain_amount "$(api GET "/api/product?uuid=$CPUUID")")"
check "finished 18+1=19" 19 "$(jget remain_amount "$(api GET "/api/product?uuid=$PRODUUID")")"

# payment: post payment on the POS invoice -> already paid; use sale invoice instead
check "sale with carrier" 201 "$(code POST /api/sale "{\"partner_uuid\":\"$PUUID\",\"carrier_id\":1,\"shipping_cost\":80,\"lines\":[{\"product_uuid\":\"$PRODUUID\",\"qty\":1,\"price_unit\":100}]}")"
SO=$(api GET /api/sale/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $o){ if(($o["state"]??"")==="draft" && ($o["shipping_cost"]??0)==80){ echo json_encode($o); break; } }')
SOUUID=$(jget uuid "$SO")
check "SO total incl shipping" 185 "$(jget amount_total "$SO")"
check "confirm SO w/ carrier" 200 "$(code POST /api/sale/confirm "{\"uuid\":\"$SOUUID\"}")"
INVUUID=$(jget invoice_uuid "$(api GET "/api/sale?uuid=$SOUUID")")
check "create payment" 201 "$(code POST /api/payment "{\"invoice_uuid\":\"$INVUUID\",\"partner_uuid\":\"$PUUID\",\"amount\":185,\"method\":\"ecpay\",\"pay_date\":1000}")"
PAY=$(api GET /api/payment/all | php -r '$j=json_decode(stream_get_contents(STDIN),true); foreach((array)$j as $p){ if(($p["invoice_uuid"]??"")===$argv[1]){ echo json_encode($p); break; } }' "$INVUUID")
PAYUUID=$(jget uuid "$PAY")
check "post payment" 200 "$(code POST /api/payment/post "{\"uuid\":\"$PAYUUID\"}")"
check "invoice paid" paid "$(jget payment_state "$(api GET "/api/account?uuid=$INVUUID")")"

# pages render
for pg in hr leave expense projects project timesheet discuss calendar event survey lunch maintenance pos mrp payment delivery barcode quality; do
  check "page /$pg" 200 "$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR" "$BASE/$pg")"
done

exit $fail
