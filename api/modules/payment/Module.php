<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\payment;

/** Payment module: /payment page + /api/payment* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\payment\controllers';
    public $defaultRoute = 'page';
}
