<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\maintenance\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\MaintenanceRequest;
use anginger\models\Partner;
use anginger\models\HrEmployee;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = MaintenanceRequest::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'partners' => Partner::find()->all(), 'employees' => HrEmployee::find()->all()]);
    }
}
