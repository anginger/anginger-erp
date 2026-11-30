<?php
use anginger\modules\payment\assets\PaymentAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '收付款紀錄 - Anginger ERP';
PaymentAsset::register($this);
?>
<div x-data="paymentPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>收付款紀錄</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>發票</th><th>客戶</th><th>金額</th><th>方式</th><th>狀態</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r.uuid">
                <tr><td x-text="r.invoice_uuid"></td><td x-text="r.partner_uuid"></td><td x-text="r.amount"></td><td x-text="r.method"></td><td x-text="r.state"></td>
                    <td>
                        <button class="ts-button is-small is-outlined" @click="openEdit(r)">編輯</button>
                        <button class="ts-button is-small is-negative is-outlined" @click="remove(r)">刪除</button>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="6" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>
    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submit()">
            <h2 x-text="mode === 1 ? '新增' : '編輯'"></h2>
            <p class="error" aria-live="polite" x-show="message" x-text="message"></p>
            <label class="app-field">invoice_uuid<select name="invoice_uuid" x-model="form.invoice_uuid"><option value="">—</option><template x-for="o in invoicess" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">partner_uuid<select name="partner_uuid" x-model="form.partner_uuid"><option value="">—</option><template x-for="o in partnerss" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">amount<div class="ts-input"><input name="amount" x-model="form.amount"></div></label>
            <label class="app-field">method<div class="ts-input"><input name="method" x-model="form.method"></div></label>
            <label class="app-field">state<div class="ts-input"><input name="state" x-model="form.state"></div></label>
            <label class="app-field">pay_date<div class="ts-input"><input name="pay_date" x-model="form.pay_date"></div></label>
            <label class="app-field">note<div class="ts-input"><textarea name="note" x-model="form.note"></textarea></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)); ?>;window.__INVOICES__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($invoices)) ?>;
window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)) ?>;</script>
