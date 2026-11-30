<?php
use anginger\modules\partner\assets\PartnerAsset;
/* @var $this \yii\web\View */
/* @var $items \anginger\models\Partner[] */
$this->title = '往來客戶 - Anginger ERP';
PartnerAsset::register($this);
?>
<div x-data="partnerPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>往來客戶</h1>
        <button class="ts-button" @click="openCreate()">+ 新增客戶</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>名稱</th><th>統編</th><th>類型</th><th>電話</th><th>Email</th><th>標籤</th><th></th></tr></thead>
            <tbody>
            <template x-for="p in filtered()" :key="p.uuid">
                <tr>
                    <td x-text="p.display_name"></td>
                    <td x-text="p.vat"></td>
                    <td>
                        <span x-show="p.customer_rank == 1">客戶</span><span x-show="p.supplier_rank == 1">供應商</span>
                    </td>
                    <td x-text="p.phone"></td>
                    <td x-text="p.email"></td>
                    <td x-text="p.tags"></td>
                    <td>
                        <button class="ts-button is-small is-outlined" @click="openEdit(p)">編輯</button>
                        <button class="ts-button is-small is-negative is-outlined" @click="remove(p)">刪除</button>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="7" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>

    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submit()">
            <h2 x-text="mode === 1 ? '新增客戶' : '編輯客戶'"></h2>
            <p class="error" aria-live="polite" x-show="message" x-text="message"></p>
            <label class="app-field">名稱<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">統一編號<div class="ts-input"><input name="vat" x-model="form.vat"></div></label>
            <label class="app-field"><input type="checkbox" x-model="form.customer_rank" true-value="1" false-value="0"> 客戶</label>
            <label class="app-field"><input type="checkbox" x-model="form.supplier_rank" true-value="1" false-value="0"> 供應商</label>
            <label class="app-field">電話<div class="ts-input"><input name="phone" x-model="form.phone"></div></label>
            <label class="app-field">Email<div class="ts-input"><input name="email" x-model="form.email"></div></label>
            <label class="app-field">地址<div class="ts-input"><input name="street" x-model="form.street"></div></label>
            <label class="app-field">標籤（逗號分隔）<div class="ts-input"><input name="tags" x-model="form.tags"></div></label>
            <label class="app-field">備註<div class="ts-input"><textarea name="note" x-model="form.note"></textarea></div></label>
            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;</script>
