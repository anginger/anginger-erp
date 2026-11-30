<?php
use anginger\modules\account\assets\AccountAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '發票帳務 - Anginger ERP';
AccountAsset::register($this);
?>
<div x-data="accountPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>發票 / 帳務</h1>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>單號</th><th>類型</th><th>狀態</th><th>統編</th><th>發票號碼</th><th>未稅</th><th>稅</th><th>總計</th><th>付款</th><th></th></tr></thead>
            <tbody>
            <template x-for="m in filtered()" :key="m.uuid">
                <tr>
                    <td x-text="m.name"></td>
                    <td x-text="m.type_label"></td>
                    <td><span class="chip" x-text="m.state_label"></span></td>
                    <td x-text="m.tw_tax_id"></td>
                    <td x-text="m.tw_invoice_number"></td>
                    <td x-text="m.amount_untaxed"></td>
                    <td x-text="m.amount_tax"></td>
                    <td x-text="m.amount_total"></td>
                    <td x-text="m.payment_state"></td>
                    <td>
                        <template x-if="m.state === 'draft'">
                            <span>
                                <button class="ts-button is-small" @click="post(m)">過帳</button>
                                <button class="ts-button is-small is-negative is-outlined" @click="cancel(m)">作廢</button>
                            </span>
                        </template>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="10" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>
</div>
<script>
window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode($items) ?>;
</script>
