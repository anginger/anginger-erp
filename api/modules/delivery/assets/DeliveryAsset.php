<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\delivery\assets;

use anginger\assets\AppAsset;
use yii\web\AssetBundle;

class DeliveryAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $js = ['assets/module-delivery.js'];
    public $jsOptions = ['position' => \yii\web\View::POS_END];
    public $depends = [AppAsset::class];
}
