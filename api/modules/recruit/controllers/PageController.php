<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\recruit\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\RecruitJob;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = RecruitJob::find()->orderBy(['_id' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
