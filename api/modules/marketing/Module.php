<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\marketing;

/** Marketing module: /marketing page + /api/marketing* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\marketing\controllers';
    public $defaultRoute = 'page';
}
