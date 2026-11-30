<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\quality;

/** Quality module: /quality page + /api/quality* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\quality\controllers';
    public $defaultRoute = 'page';
}
