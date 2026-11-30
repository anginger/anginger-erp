<?php
use anginger\modules\project\assets\ProjectAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '專案任務 - Anginger ERP';
ProjectAsset::register($this);
?>
<div x-data="projectPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>專案任務</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>專案</th><th>任務</th><th>階段</th><th>負責人</th><th>優先</th><th>工時</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r.uuid">
                <tr><td x-text="r.project_uuid"></td><td x-text="r.display_name"></td><td x-text="r.stage"></td><td x-text="r.assignee_uuid"></td><td x-text="r.priority"></td><td x-text="r.effective_hours"></td>
                    <td>
                        <button class="ts-button is-small is-outlined" @click="openEdit(r)">編輯</button>
                        <button class="ts-button is-small is-negative is-outlined" @click="remove(r)">刪除</button>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="7" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>
    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submit()">
            <h2 x-text="mode === 1 ? '新增' : '編輯'"></h2>
            <p class="error" aria-live="polite" x-show="message" x-text="message"></p>
            <label class="app-field">project_uuid<select name="project_uuid" x-model="form.project_uuid"><option value="">—</option><template x-for="o in projectss" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">display_name<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">stage<div class="ts-input"><input name="stage" x-model="form.stage"></div></label>
            <label class="app-field">assignee_uuid<select name="assignee_uuid" x-model="form.assignee_uuid"><option value="">—</option><template x-for="o in employeess" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">priority<div class="ts-input"><input name="priority" x-model="form.priority"></div></label>
            <label class="app-field">planned_hours<div class="ts-input"><input name="planned_hours" x-model="form.planned_hours"></div></label>
            <label class="app-field">effective_hours<div class="ts-input"><input name="effective_hours" x-model="form.effective_hours"></div></label>
            <label class="app-field">deadline<div class="ts-input"><input name="deadline" x-model="form.deadline"></div></label>
            <label class="app-field">description<div class="ts-input"><textarea name="description" x-model="form.description"></textarea></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;window.__EMPLOYEES__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($employees)); ?>;window.__PROJECTS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($projects)); ?>;</script>
