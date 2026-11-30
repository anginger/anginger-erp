<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\projects\assets;

use anginger\assets\AppAsset;
use yii\web\AssetBundle;

class ProjectsAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $js = ['assets/module-projects.js'];
    public $jsOptions = ['position' => \yii\web\View::POS_END];
    public $depends = [AppAsset::class];
}
