<?php
use anginger\modules\mrp\assets\MrpAsset;
/* @var $this \yii\web\View */
/* @var $boms array */
/* @var $work_orders array */
/* @var $products \anginger\models\Product[] */
$this->title = '生產製造 - Anginger ERP';
MrpAsset::register($this);
?>
<div x-data="mrpPage()">
    <div class="page-head">
        <h1>生產製造（BOM / 工單）</h1>
        <button class="ts-button" @click="openBom()">+ 新增 BOM</button>
    </div>
    <h2>BOM 清單</h2>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>名稱</th><th>成品</th><th>數量</th><th>組成</th><th></th></tr></thead>
            <tbody>
            <template x-for="b in boms" :key="b.uuid">
                <tr>
                    <td x-text="b.display_name"></td>
                    <td x-text="b.product_uuid"></td>
                    <td x-text="b.qty"></td>
                    <td x-text="(b.lines||[]).map(l => l.display_name + ' x' + l.qty).join('; ')"></td>
                    <td><button class="ts-button is-small" @click="makeWo(b)">開工單</button></td>
                </tr>
            </template>
            <tr x-show="boms.length === 0"><td colspan="5" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>
    <h2>工單</h2>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>成品</th><th>數量</th><th>狀態</th><th></th></tr></thead>
            <tbody>
            <template x-for="w in work_orders" :key="w.uuid">
                <tr>
                    <td x-text="w.display_name"></td>
                    <td x-text="w.qty"></td>
                    <td><span class="chip" x-text="w.state"></span></td>
                    <td><button x-show="w.state !== 'done'" class="ts-button is-small" @click="produce(w)">生產入庫</button></td>
                </tr>
            </template>
            <tr x-show="work_orders.length === 0"><td colspan="4" class="empty">尚無工單</td></tr>
            </tbody>
        </table>
    </div>
    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submitBom()">
            <h2>新增 BOM</h2>
            <p class="error" x-show="message" x-text="message"></p>
            <label class="app-field">名稱<div class="ts-input"><input x-model="bomForm.display_name"></div></label>
            <label class="app-field">成品
                <select x-model="bomForm.product_uuid"><option value="">選擇成品</option>
                <template x-for="p in products" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name"></option></template></select>
            </label>
            <label class="app-field">數量<div class="ts-input"><input type="number" step="any" x-model="bomForm.qty"></div></label>
            <template x-for="(l, i) in bomForm.lines" :key="i">
                <div class="ts-input" style="display:flex;gap:.5rem;margin-bottom:.4rem">
                    <select x-model="l.product_uuid"><option value="">選擇原料</option>
                    <template x-for="p in products" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name"></option></template></select>
                    <input type="number" step="any" x-model="l.qty" style="width:6rem" aria-label="用量">
                    <button class="ts-button is-small is-negative is-outlined" type="button" @click="bomForm.lines.splice(i,1)">✕</button>
                </div>
            </template>
            <button class="ts-button is-small is-outlined" type="button" @click="bomForm.lines.push({product_uuid:'',qty:1})">+ 新增原料</button>
            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>
window.__BOMS__ = <?= \yii\helpers\Json::htmlEncode($boms) ?>;
window.__WOS__ = <?= \yii\helpers\Json::htmlEncode($work_orders) ?>;
window.__PRODUCTS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($products)) ?>;
</script>
