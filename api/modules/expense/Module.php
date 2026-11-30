<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\expense;

/** Expense module: /expense page + /api/expense* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\expense\controllers';
    public $defaultRoute = 'page';
}
