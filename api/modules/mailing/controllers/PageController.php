<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\mailing\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\MailingCampaign;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = MailingCampaign::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
