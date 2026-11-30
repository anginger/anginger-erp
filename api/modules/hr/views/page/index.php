<?php
use anginger\modules\hr\assets\HrAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '員工資料 - Anginger ERP';
HrAsset::register($this);
?>
<div x-data="hrPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>員工資料</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>姓名</th><th>部門</th><th>職稱</th><th>Email</th><th>電話</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r.uuid">
                <tr><td x-text="r.display_name"></td><td x-text="r.department"></td><td x-text="r.job_title"></td><td x-text="r.work_email"></td><td x-text="r.work_phone"></td>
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
            <label class="app-field">display_name<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">department<div class="ts-input"><input name="department" x-model="form.department"></div></label>
            <label class="app-field">job_title<div class="ts-input"><input name="job_title" x-model="form.job_title"></div></label>
            <label class="app-field">work_email<div class="ts-input"><input name="work_email" x-model="form.work_email"></div></label>
            <label class="app-field">work_phone<div class="ts-input"><input name="work_phone" x-model="form.work_phone"></div></label>
            <label class="app-field">user_uuid<div class="ts-input"><input name="user_uuid" x-model="form.user_uuid"></div></label>
            <label class="app-field">note<div class="ts-input"><textarea name="note" x-model="form.note"></textarea></div></label>
            <label class="app-field"><input type="checkbox" name="active" x-model="form.active" true-value="1" false-value="0"> active</label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;</script>
