<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\leave;

/** Leave module: /leave page + /api/leave* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\leave\controllers';
    public $defaultRoute = 'page';
}
