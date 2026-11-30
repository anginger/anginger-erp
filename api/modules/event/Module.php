<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\event;

/** Event module: /event page + /api/event* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\event\controllers';
    public $defaultRoute = 'page';
}
