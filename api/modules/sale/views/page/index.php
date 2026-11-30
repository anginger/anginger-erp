<?php
use anginger\modules\sale\assets\SaleAsset;
/* @var $this \yii\web\View */
/* @var $items array */
/* @var $partners \anginger\models\Partner[] */
/* @var $products \anginger\models\Product[] */
$this->title = '銷售訂單 - Anginger ERP';
SaleAsset::register($this);
?>
<div x-data="salePage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>銷售訂單</h1>
        <button class="ts-button" @click="openCreate()">+ 新增報價</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>單號</th><th>客戶</th><th>狀態</th><th>未稅</th><th>稅</th><th>總計</th><th>明細</th><th></th></tr></thead>
            <tbody>
            <template x-for="o in filtered()" :key="o.uuid">
                <tr>
                    <td x-text="o.name"></td>
                    <td x-text="partnerName(o.partner_uuid)"></td>
                    <td><span class="chip" x-text="o.state_label"></span></td>
                    <td x-text="o.amount_untaxed"></td>
                    <td x-text="o.amount_tax"></td>
                    <td x-text="o.amount_total"></td>
                    <td x-text="(o.lines||[]).map(l => l.display_name + ' x' + l.qty).join('; ')"></td>
                    <td>
                        <template x-if="o.state === 'draft' || o.state === 'sent'">
                            <span>
                                <button class="ts-button is-small" @click="confirm(o)">確認</button>
                                <button class="ts-button is-small is-negative is-outlined" @click="cancel(o)">取消</button>
                            </span>
                        </template>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="8" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>

    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submit()">
            <h2>新增報價</h2>
            <p class="error" aria-live="polite" x-show="message" x-text="message"></p>
            <label class="app-field">客戶
                <select name="partner_uuid" x-model="form.partner_uuid">
                    <option value="">—</option>
                    <template x-for="p in partners" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name"></option></template>
                </select>
            </label>
            <template x-for="(l, i) in form.lines" :key="i">
                <div class="ts-input" style="display:flex;gap:.5rem;margin-bottom:.4rem">
                    <select :name="'lines[' + i + '][product_uuid]'" x-model="l.product_uuid">
                        <option value="">選擇產品</option>
                        <template x-for="p in products" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name + ' ($' + p.sell_value + ')'"></option></template>
                    </select>
                    <input type="number" step="any" x-model="l.qty" aria-label="數量" style="width:6rem">
                    <input type="number" x-model="l.price_unit" aria-label="單價" style="width:7rem">
                    <button class="ts-button is-small is-negative is-outlined" type="button" @click="form.lines.splice(i, 1)">✕</button>
                </div>
            </template>
            <button class="ts-button is-small is-outlined" type="button" @click="addLine()">+ 新增明細</button>
            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>
window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode($items) ?>;
window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)) ?>;
window.__PRODUCTS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($products)) ?>;
</script>
