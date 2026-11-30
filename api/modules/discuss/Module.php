<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\discuss;

/** Discuss module: /discuss page + /api/discuss* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\discuss\controllers';
    public $defaultRoute = 'page';
}
