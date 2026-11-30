<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\timesheet;

/** Timesheet module: /timesheet page + /api/timesheet* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\timesheet\controllers';
    public $defaultRoute = 'page';
}
