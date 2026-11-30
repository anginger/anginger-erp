<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\project;

/** Project tasks module: /project page + /api/project* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\project\controllers';
    public $defaultRoute = 'page';
}
