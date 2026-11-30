<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\shop\assets;

use anginger\assets\AppAsset;
use yii\web\AssetBundle;

class ShopAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $js = ['assets/module-shop.js'];
    public $jsOptions = ['position' => \yii\web\View::POS_END];
    public $depends = [AppAsset::class];
}
