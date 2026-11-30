<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\delivery\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\DeliveryCarrier;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = DeliveryCarrier::find()->orderBy(['_id' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items]);
    }
}
