<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\recruit;

/** Recruitment module: /recruit page + /api/recruit* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\recruit\controllers';
    public $defaultRoute = 'page';
}
