<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\expense\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\HrExpense;
use anginger\models\HrEmployee;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = HrExpense::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'employees' => HrEmployee::find()->all()]);
    }
}
