<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\delivery;

/** Delivery module: /delivery page + /api/delivery* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\delivery\controllers';
    public $defaultRoute = 'page';
}
