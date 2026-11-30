<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\calendar\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\CalendarEvent;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = CalendarEvent::find()->orderBy(['start_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
