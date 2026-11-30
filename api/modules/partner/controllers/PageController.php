<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * Server-rendered partner page (/partner).
 */

namespace anginger\modules\partner\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Partner;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = Partner::find()->where(['active' => 1])->orderBy(['display_name' => SORT_ASC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
