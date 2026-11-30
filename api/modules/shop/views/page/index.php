<?php
use anginger\modules\shop\assets\ShopAsset;
/* @var $this \yii\web\View */
/* @var $products \anginger\models\Product[] */
/* @var $cart \anginger\models\ShopCart|null */
/* @var $lines array */
/* @var $partners \anginger\models\Partner[] */
$this->title = '線上商店 - Anginger ERP';
ShopAsset::register($this);
?>
<div x-data="shopPage()">
    <div class="page-head"><h1>線上商店</h1></div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>品項</th><th>品號</th><th>售價</th><th>庫存</th><th></th></tr></thead>
            <tbody>
            <template x-for="p in products" :key="p.uuid">
                <tr>
                    <td x-text="p.display_name"></td>
                    <td x-text="p.default_code"></td>
                    <td x-text="p.sell_value"></td>
                    <td x-text="p.remain_amount"></td>
                    <td><button class="ts-button is-small" @click="add(p)">加入購物車</button></td>
                </tr>
            </template>
            <tr x-show="products.length === 0"><td colspan="5" class="empty">尚無商品</td></tr>
            </tbody>
        </table>
    </div>
    <h2>購物車</h2>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>品項</th><th>數量</th><th>單價</th><th>小計</th></tr></thead>
            <tbody>
            <template x-for="l in cartLines" :key="l._id">
                <tr><td x-text="l.display_name"></td><td x-text="l.qty"></td><td x-text="l.price_unit"></td><td x-text="Math.round(l.qty * l.price_unit)"></td></tr>
            </template>
            <tr x-show="cartLines.length === 0"><td colspan="4" class="empty">購物車是空的</td></tr>
            </tbody>
        </table>
        <div style="margin-top:1rem;display:flex;gap:.5rem;align-items:end">
            <label class="app-field">結帳客戶
                <select x-model="partnerUuid"><option value="">—</option>
                <template x-for="p in partners" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name"></option></template></select>
            </label>
            <button class="ts-button" @click="checkout()" :disabled="cartLines.length === 0">結帳</button>
        </div>
        <p class="error" x-show="message" x-text="message"></p>
    </div>
</div>
<script>
window.__PRODUCTS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($products)) ?>;
window.__CART__ = <?= \yii\helpers\Json::htmlEncode($cart) ?>;
window.__LINES__ = <?= \yii\helpers\Json::htmlEncode($lines) ?>;
window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)) ?>;
</script>
