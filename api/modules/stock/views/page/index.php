<?php
use anginger\modules\stock\assets\StockAsset;
/* @var $this \yii\web\View */
/* @var $items array */
$this->title = '庫存撥貨 - Anginger ERP';
StockAsset::register($this);
?>
<div x-data="stockPage()">
    <div class="page-head">
        <div class="ts-input app-search"><input type="search" placeholder="搜尋…" x-model="q" aria-label="搜尋列表"></div>
        <h1>庫存撥貨單</h1>
    </div>
    <div class="ts-box is-flush">
        <table class="ts-table">
            <thead><tr><th>單號</th><th>類型</th><th>狀態</th><th>來源→目的</th><th>明細</th><th></th></tr></thead>
            <tbody>
            <template x-for="p in filtered()" :key="p.uuid">
                <tr>
                    <td x-text="p.name"></td>
                    <td x-text="typeLabel(p.type)"></td>
                    <td><span class="chip" x-text="p.state_label"></span></td>
                    <td x-text="loc(p.location_src_id) + ' → ' + loc(p.location_dest_id)"></td>
                    <td x-text="(p.moves||[]).map(m => m.display_name + ' x' + m.qty).join('; ')"></td>
                    <td>
                        <template x-if="p.state !== 'done' && p.state !== 'cancel'">
                            <span>
                                <button class="ts-button is-small" @click="validate(p)">驗證過帳</button>
                                <button class="ts-button is-small is-negative is-outlined" @click="cancel(p)">取消</button>
                            </span>
                        </template>
                    </td>
                </tr>
            </template>
            <tr x-show="filtered().length === 0"><td colspan="6" class="empty">尚無資料</td></tr>
            </tbody>
        </table>
    </div>
</div>
<script>
window.__ITEMS__ = <?= \yii\helpers\Json::htmlEncode($items) ?>;
</script>
