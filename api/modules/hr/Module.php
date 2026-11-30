<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\hr;

/** HR module: /hr page + /api/hr* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\hr\controllers';
    public $defaultRoute = 'page';
}
