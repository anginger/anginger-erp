<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\timesheet\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Timesheet;
use anginger\models\HrEmployee;
use anginger\models\ProjectTask;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = Timesheet::find()->orderBy(['work_date' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'employees' => HrEmployee::find()->all(), 'tasks' => ProjectTask::find()->all()]);
    }
}
