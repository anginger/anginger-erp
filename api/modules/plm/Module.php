<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\plm;

/** PLM module: /plm page + /api/plm* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\plm\controllers';
    public $defaultRoute = 'page';
}
