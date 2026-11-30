<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\mailing;

/** Mailing module: /mailing page + /api/mailing* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\mailing\controllers';
    public $defaultRoute = 'page';
}
