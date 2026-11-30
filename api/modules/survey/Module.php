<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\survey;

/** Survey module: /survey page + /api/survey* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\survey\controllers';
    public $defaultRoute = 'page';
}
