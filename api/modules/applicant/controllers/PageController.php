<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\applicant\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\RecruitApplicant;
use anginger\models\Partner;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = RecruitApplicant::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'partners' => Partner::find()->all()]);
    }
}
