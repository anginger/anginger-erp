<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\payment\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Payment;
use anginger\models\AccountMove;
use anginger\models\Partner;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = Payment::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'invoices' => AccountMove::find()->all(), 'partners' => Partner::find()->where(['active' => 1])->all()]);
    }
}
