<?php
use anginger\modules\lunch\assets\LunchAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '午餐訂購 - Anginger ERP';
LunchAsset::register($this);
?>
<div x-data="lunchPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>午餐訂購</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>品項</th><th>數量</th><th>金額</th><th>日期</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r._id">
                <tr><td x-text="r.display_name"></td><td x-text="r.qty"></td><td x-text="r.price"></td><td x-text="r.order_date"></td>
                    <td>
                        <button class="ts-button is-small is-outlined" @click="openEdit(r)">編輯</button>
                        <button class="ts-button is-small is-negative is-outlined" @click="remove(r)">刪除</button>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="5" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>
    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submit()">
            <h2 x-text="mode === 1 ? '新增' : '編輯'"></h2>
            <p class="error" aria-live="polite" x-show="message" x-text="message"></p>
            <label class="app-field">user_uuid<div class="ts-input"><input name="user_uuid" x-model="form.user_uuid"></div></label>
            <label class="app-field">product_uuid<select name="product_uuid" x-model="form.product_uuid"><option value="">—</option><template x-for="o in productss" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">display_name<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">qty<div class="ts-input"><input name="qty" x-model="form.qty"></div></label>
            <label class="app-field">price<div class="ts-input"><input name="price" x-model="form.price"></div></label>
            <label class="app-field">order_date<div class="ts-input"><input name="order_date" x-model="form.order_date"></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;window.__PRODUCTS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($products)); ?>;</script>
