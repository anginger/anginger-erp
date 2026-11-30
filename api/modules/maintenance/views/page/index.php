<?php
use anginger\modules\maintenance\assets\MaintenanceAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '設備保養 - Anginger ERP';
MaintenanceAsset::register($this);
?>
<div x-data="maintenancePage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>設備保養</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>標題</th><th>設備</th><th>優先</th><th>狀態</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r.uuid">
                <tr><td x-text="r.display_name"></td><td x-text="r.equipment"></td><td x-text="r.priority"></td><td x-text="r.state"></td>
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
            <label class="app-field">display_name<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">equipment<div class="ts-input"><input name="equipment" x-model="form.equipment"></div></label>
            <label class="app-field">partner_uuid<select name="partner_uuid" x-model="form.partner_uuid"><option value="">—</option><template x-for="o in partnerss" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">priority<div class="ts-input"><input name="priority" x-model="form.priority"></div></label>
            <label class="app-field">assignee_uuid<select name="assignee_uuid" x-model="form.assignee_uuid"><option value="">—</option><template x-for="o in employeess" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">state<div class="ts-input"><input name="state" x-model="form.state"></div></label>
            <label class="app-field">description<div class="ts-input"><textarea name="description" x-model="form.description"></textarea></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)); ?>;window.__EMPLOYEES__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($employees)); ?>;</script>
