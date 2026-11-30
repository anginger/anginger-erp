<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * Server-rendered CRM pipeline page (/crm).
 */

namespace anginger\modules\crm\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\CrmLead;
use anginger\models\Partner;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = CrmLead::find()->where(['active' => 1])->orderBy(['created_time' => SORT_DESC])->all();
        $partners = Partner::find()->where(['active' => 1])->orderBy(['display_name' => SORT_ASC])->all();
        return $this->render('index', ['items' => $items, 'partners' => $partners]);
    }
}
