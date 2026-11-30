<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\marketing\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\MarketingCampaign;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = MarketingCampaign::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
