<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\survey\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Survey;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = Survey::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
