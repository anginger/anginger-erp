<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\maintenance;

/** Maintenance module: /maintenance page + /api/maintenance* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\maintenance\controllers';
    public $defaultRoute = 'page';
}
