<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\applicant;

/** Applicant module: /applicant page + /api/applicant* JSON API. */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'anginger\modules\applicant\controllers';
    public $defaultRoute = 'page';
}
