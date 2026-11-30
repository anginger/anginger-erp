<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\leave\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\HrLeave;
use anginger\models\HrEmployee;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = HrLeave::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'employees' => HrEmployee::find()->all()]);
    }
}
