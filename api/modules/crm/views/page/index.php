<?php
use anginger\modules\crm\assets\CrmAsset;
use anginger\models\CrmLead;
/* @var $this \yii\web\View */
/* @var $items \anginger\models\CrmLead[] */
/* @var $partners \anginger\models\Partner[] */
$this->title = 'CRM 商機 - Anginger ERP';
CrmAsset::register($this);
$stages = CrmLead::STAGES;
?>
<div x-data="crmPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>CRM 商機</h1>
        <button class="ts-button" @click="openCreate()">+ 新增商機</button>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>商機</th><th>客戶</th><th>階段</th><th>機率%</th><th>預期收入</th><th>下一步</th><th></th></tr></thead>
            <tbody>
            <template x-for="l in filtered()" :key="l.uuid">
                <tr>
                    <td x-text="l.display_name"></td>
                    <td x-text="partnerName(l.partner_uuid)"></td>
                    <td><span class="chip" x-text="stageLabel(l.stage)"></span></td>
                    <td x-text="l.probability"></td>
                    <td x-text="l.expected_revenue"></td>
                    <td x-text="l.next_action"></td>
                    <td>
                        <button class="ts-button is-small is-outlined" @click="openEdit(l)">編輯</button>
                        <button class="ts-button is-small is-negative is-outlined" @click="remove(l)">刪除</button>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="7" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>

    <dialog class="ts-modal" :open="mode !== 0" @click.self="mode = 0">
        <form class="content" @submit.prevent="submit()">
            <h2 x-text="mode === 1 ? '新增商機' : '編輯商機'"></h2>
            <p class="error" aria-live="polite" x-show="message" x-text="message"></p>
            <label class="app-field">標題<div class="ts-input"><input name="display_name" x-model="form.display_name"></div></label>
            <label class="app-field">客戶
                <select name="partner_uuid" x-model="form.partner_uuid">
                    <option value="">—</option>
                    <template x-for="p in partners" :key="p.uuid"><option :value="p.uuid" x-text="p.display_name"></option></template>
                </select>
            </label>
            <label class="app-field">階段
                <select name="stage" x-model="form.stage">
                    <?php foreach ($stages as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?>
                </select>
            </label>
            <label class="app-field">機率 %<div class="ts-input"><input type="number" name="probability" x-model="form.probability"></div></label>
            <label class="app-field">預期收入<div class="ts-input"><input type="number" name="expected_revenue" x-model="form.expected_revenue"></div></label>
            <label class="app-field">下一步動作<div class="ts-input"><input name="next_action" x-model="form.next_action"></div></label>
            <label class="app-field">備註<div class="ts-input"><textarea name="description" x-model="form.description"></textarea></div></label>
            <div class="ts-buttons is-end-aligned">
                <button class="ts-button is-outlined" type="button" @click="mode = 0">取消</button>
                <button class="ts-button" type="submit">送出</button>
            </div>
        </form>
    </dialog>
</div>
<script>
window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($items)) ?>;
window.__PARTNERS__ = <?= \yii\helpers\Json::htmlEncode(\yii\helpers\ArrayHelper::toArray($partners)) ?>;
window.__STAGES__ = <?= \yii\helpers\Json::htmlEncode($stages) ?>;
</script>
