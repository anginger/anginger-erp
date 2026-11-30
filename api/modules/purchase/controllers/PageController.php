<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * Server-rendered purchase page (/purchase).
 */

namespace anginger\modules\purchase\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Partner;
use anginger\models\Product;
use anginger\models\PurchaseOrder;
use anginger\models\PurchaseOrderLine;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $orders = PurchaseOrder::find()->orderBy(['created_time' => SORT_DESC])->all();
        $items = [];
        foreach ($orders as $o) {
            $lines = PurchaseOrderLine::find()->where(['order_uuid' => $o->uuid])->all();
            $items[] = array_merge($o->toArray(), [
                'state_label' => PurchaseOrder::STATES[$o->state] ?? $o->state,
                'lines' => $lines,
            ]);
        }
        return $this->render('index', [
            'items' => $items,
            'partners' => Partner::find()->where(['active' => 1, 'supplier_rank' => 1])->orderBy(['display_name' => SORT_ASC])->all(),
            'products' => Product::find()->where(['active' => 1])->orderBy(['display_name' => SORT_ASC])->all(),
        ]);
    }
}
