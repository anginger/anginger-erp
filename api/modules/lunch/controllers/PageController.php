<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\lunch\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\LunchOrder;
use anginger\models\Product;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = LunchOrder::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'products' => Product::find()->all()]);
    }
}
