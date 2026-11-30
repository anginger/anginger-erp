<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\calendar;

/** Calendar module: /calendar page + /api/calendar* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\calendar\controllers';
    public $defaultRoute = 'page';
}
