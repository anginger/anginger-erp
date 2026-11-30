<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * Server-rendered sales page (/sale).
 */

namespace anginger\modules\sale\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Partner;
use anginger\models\Product;
use anginger\models\SaleOrder;
use anginger\models\SaleOrderLine;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $orders = SaleOrder::find()->orderBy(['created_time' => SORT_DESC])->all();
        $items = [];
        foreach ($orders as $o) {
            $lines = SaleOrderLine::find()->where(['order_uuid' => $o->uuid])->all();
            $items[] = array_merge($o->toArray(), [
                'state_label' => SaleOrder::STATES[$o->state] ?? $o->state,
                'lines' => $lines,
            ]);
        }
        return $this->render('index', [
            'items' => $items,
            'partners' => Partner::find()->where(['active' => 1])->orderBy(['display_name' => SORT_ASC])->all(),
            'products' => Product::find()->where(['active' => 1])->orderBy(['display_name' => SORT_ASC])->all(),
        ]);
    }
}
