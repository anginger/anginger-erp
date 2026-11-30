<?php
use anginger\modules\pos\assets\PosAsset;
/* @var $this \yii\web\View */
/* @var $orders array */
/* @var $session \anginger\models\PosSession|null */
/* @var $partners \anginger\models\Partner[] */
/* @var $products \anginger\models\Product[] */
$this->title = 'POS 收銀 - Anginger ERP';
PosAsset::register($this);
?>
<div x-data="posPage()">
    <div class="page-head">
        <h1>POS 收銀</h1>
        <template x-if="session"><span class="chip">開班中：<span x-text="session.name"></span></span></template>
        <template x-if="!session"><button class="ts-button" @click="openSession()">+ 開班</button></template>
        <template x-if="session"><button class="ts-button is-negative is-outlined" @click="closeSession()">關班</button></template>
        <button class="ts-button" @click="openCreate()" :disabled="!session">+ 新增訂單</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>訂單</th><th>狀態</th><th>未稅</th><th>稅</th><th>總計</th><th>明細</th><th></th></tr></thead>
            <tbody>
            <template x-for="o in orders" :key="o.uuid">
                <tr>
                    <td x-text="o.name"></td>
                    <td><span class="chip" x-text="o.state"></span></td>
                    <td x-text="o.amount_untaxed"></td>
                    <td x-text="o.amount_tax"></td>
                    <td x-text="o.amount_total"></td>
                    <td x-text="(o.lines||[]).map(l => l.display_name + ' x' + l.qty).join('; ')"></td>
                    <td><button x-show="o.state === 'draft'" class="ts-button is-small" @click="pay(o)">收款</button></td>
                </tr>
            </template>
            <tr x-show="orders.length === 0"><td colspan="7" class="empty">尚無訂單</td></tr>
            </tbody>
        </table>
    </div>
    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submit()">
            <h2>新增 POS 訂單</h2>
            <p class="error" x-show="message" x-text="message"></p>
            <label class="app-field">客戶（選填）
                <select x-model="form.partner_uuid"><option value="">散客</option>
                <template x-for="p in partners" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name"></option></template></select>
            </label>
            <template x-for="(l, i) in form.lines" :key="i">
                <div class="ts-input" style="display:flex;gap:.5rem;margin-bottom:.4rem">
                    <select x-model="l.product_uuid"><option value="">選擇品項</option>
                    <template x-for="p in products" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name + ' ($' + p.sell_value + ')'"></option></template></select>
                    <input type="number" step="any" x-model="l.qty" style="width:6rem" aria-label="數量">
                    <input type="number" x-model="l.price_unit" style="width:7rem" aria-label="單價">
                    <button class="ts-button is-small is-negative is-outlined" type="button" @click="form.lines.splice(i,1)">✕</button>
                </div>
            </template>
            <button class="ts-button is-small is-outlined" type="button" @click="form.lines.push({product_uuid:'',qty:1,price_unit:0})">+ 新增品項</button>
            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>
window.__ORDERS__ = <?= \yii\helpers\Json::htmlEncode($orders) ?>;
window.__SESSION__ = <?= \yii\helpers\Json::htmlEncode($session) ?>;
window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)) ?>;
window.__PRODUCTS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($products)) ?>;
</script>
