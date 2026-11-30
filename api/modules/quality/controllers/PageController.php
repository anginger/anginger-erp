<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\quality\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\QualityCheck;
use anginger\models\Product;
use anginger\models\StockPicking;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $items = QualityCheck::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->render('index', ['items' => $items, 'products' => Product::find()->all(), 'pickings' => StockPicking::find()->all()]);
    }
}
