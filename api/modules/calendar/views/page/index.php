<?php
use anginger\modules\calendar\assets\CalendarAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '行事曆 - Anginger ERP';
CalendarAsset::register($this);
?>
<div x-data="calendarPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>行事曆</h1>
        <button class="ts-button" @click="openCreate()">+ 新增</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>活動</th><th>開始</th><th>結束</th><th>地點</th><th></th></tr></thead>
            <tbody>
            <template x-for="r in filtered()" :key="r.uuid">
                <tr><td x-text="r.display_name"></td><td x-text="r.start_time"></td><td x-text="r.end_time"></td><td x-text="r.location"></td>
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
            <label class="app-field">start_time<div class="ts-input"><input name="start_time" x-model="form.start_time"></div></label>
            <label class="app-field">end_time<div class="ts-input"><input name="end_time" x-model="form.end_time"></div></label>
            <label class="app-field"><input type="checkbox" name="all_day" x-model="form.all_day" true-value="1" false-value="0"> all_day</label>
            <label class="app-field">location<div class="ts-input"><input name="location" x-model="form.location"></div></label>
            <label class="app-field">description<div class="ts-input"><textarea name="description" x-model="form.description"></textarea></div></label>

            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;</script>
