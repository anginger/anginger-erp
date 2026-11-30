<?php
use anginger\modules\leave\assets\LeaveAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '請假申請 - Anginger ERP';
LeaveAsset::register($this);
?>
<div x-data="leavePage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>請假申請</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>員工</th><th>假別</th><th>天數</th><th>狀態</th><th>原因</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r.uuid">
                <tr><td x-text="r.employee_uuid"></td><td x-text="r.leave_type"></td><td x-text="r.days"></td><td x-text="r.state"></td><td x-text="r.reason"></td>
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
            <label class="app-field">employee_uuid<select name="employee_uuid" x-model="form.employee_uuid"><option value="">—</option><template x-for="o in employeess" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">leave_type<div class="ts-input"><input name="leave_type" x-model="form.leave_type"></div></label>
            <label class="app-field">start_time<div class="ts-input"><input name="start_time" x-model="form.start_time"></div></label>
            <label class="app-field">end_time<div class="ts-input"><input name="end_time" x-model="form.end_time"></div></label>
            <label class="app-field">days<div class="ts-input"><input name="days" x-model="form.days"></div></label>
            <label class="app-field">state<div class="ts-input"><input name="state" x-model="form.state"></div></label>
            <label class="app-field">reason<div class="ts-input"><textarea name="reason" x-model="form.reason"></textarea></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;window.__EMPLOYEES__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($employees)); ?>;</script>
