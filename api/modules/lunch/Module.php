<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\lunch;

/** Lunch module: /lunch page + /api/lunch* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\lunch\controllers';
    public $defaultRoute = 'page';
}
