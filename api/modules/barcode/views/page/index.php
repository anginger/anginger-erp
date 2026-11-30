<?php
use anginger\modules\barcode\assets\BarcodeAsset;
/* @var $this \yii\web\View */
$this->title = '條碼掃描 - Anginger ERP';
BarcodeAsset::register($this);
?>
<div x-data="barcodePage()">
    <div class="page-head"><h1>條碼掃描查詢</h1></div>
    <div class="ts-box">
        <div class="ts-input" style="max-width:30rem"><input x-model="code" @keyup.enter="lookup()" placeholder="掃描或輸入品號 (default_code)…" autofocus></div>
        <p style="margin-top:.5rem"><button class="ts-button" @click="lookup()">查詢</button></p>
        <div x-show="found" style="margin-top:1rem">
            <p><strong x-text="found.display_name"></strong>（品號：<span x-text="found.default_code"></span>）</p>
            <p>成本 <span x-text="found.cost_value"></span>｜售價 <span x-text="found.sell_value"></span>｜庫存 <span x-text="found.remain_amount"></span></p>
        </div>
        <p class="error" x-show="message" x-text="message"></p>
    </div>
</div>
