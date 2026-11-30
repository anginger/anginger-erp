<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\discuss\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\DiscussChannel;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = DiscussChannel::find()->orderBy(['_id' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
