<?php
use anginger\modules\applicant\assets\ApplicantAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '應徵者 - Anginger ERP';
ApplicantAsset::register($this);
?>
<div x-data="applicantPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>應徵者</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>姓名</th><th>職缺</th><th>Email</th><th>階段</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r._id">
                <tr><td x-text="r.display_name"></td><td x-text="r.job_id"></td><td x-text="r.email"></td><td x-text="r.stage"></td>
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
            <label class="app-field">job_id<div class="ts-input"><input name="job_id" x-model="form.job_id"></div></label>
            <label class="app-field">display_name<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">email<div class="ts-input"><input name="email" x-model="form.email"></div></label>
            <label class="app-field">phone<div class="ts-input"><input name="phone" x-model="form.phone"></div></label>
            <label class="app-field">partner_uuid<select name="partner_uuid" x-model="form.partner_uuid"><option value="">—</option><template x-for="o in partnerss" :key="o.uuid"><option :value="o.uuid" x-text="o.display_name"></option></template></select></label>
            <label class="app-field">stage<div class="ts-input"><input name="stage" x-model="form.stage"></div></label>
            <label class="app-field">resume_note<div class="ts-input"><textarea name="resume_note" x-model="form.resume_note"></textarea></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)); ?>;</script>
