<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\project\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\ProjectTask;
use anginger\models\HrEmployee;
use anginger\models\ProjectProject;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = ProjectTask::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'employees' => HrEmployee::find()->all(), 'projects' => ProjectProject::find()->all()]);
    }
}
