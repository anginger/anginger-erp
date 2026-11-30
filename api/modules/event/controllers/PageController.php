<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\event\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\EventEvent;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = EventEvent::find()->orderBy(['date_begin' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
