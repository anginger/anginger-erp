<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\maintenance\assets;

use anginger\assets\AppAsset;
use yii\web\AssetBundle;

class MaintenanceAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $js = ['assets/module-maintenance.js'];
    public $jsOptions = ['position' => \yii\web\View::POS_END];
    public $depends = [AppAsset::class];
}
