<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\projects;

/** Projects module: /projects page + /api/projects* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\projects\controllers';
    public $defaultRoute = 'page';
}
