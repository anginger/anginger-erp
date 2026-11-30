<?php
use anginger\modules\timesheet\assets\TimesheetAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '工時登記 - Anginger ERP';
TimesheetAsset::register($this);
?>
<div x-data="timesheetPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>工時登記</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>任務</th><th>員工</th><th>說明</th><th>工時</th><th>日期</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r.uuid">
                <tr><td x-text="r.task_uuid"></td><td x-text="r.employee_uuid"></td><td x-text="r.display_name"></td><td x-text="r.hours"></td><td x-text="r.work_date"></td>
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
            <label class="app-field">task_uuid<select name="task_uuid" x-model="form.task_uuid"><option value="">—</option><template x-for="o in taskss" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">employee_uuid<select name="employee_uuid" x-model="form.employee_uuid"><option value="">—</option><template x-for="o in employeess" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">display_name<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">hours<div class="ts-input"><input name="hours" x-model="form.hours"></div></label>
            <label class="app-field">work_date<div class="ts-input"><input name="work_date" x-model="form.work_date"></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;window.__EMPLOYEES__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($employees)); ?>;window.__TASKS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($tasks)); ?>;</script>
