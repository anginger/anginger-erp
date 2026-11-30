<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\pos\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Partner;
use anginger\models\PosOrder;
use anginger\models\PosOrderLine;
use anginger\models\PosSession;
use anginger\models\Product;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $orders = [];
        foreach (PosOrder::find()->orderBy(['created_time' => SORT_DESC])->all() as $o) {
            $orders[] = array_merge($o->toArray(), ['lines' => PosOrderLine::find()->where(['order_uuid' => $o->uuid])->all()]);
        }
        return $this->render('index', [
            'orders' => $orders,
            'session' => PosSession::find()->where(['state' => 'open'])->one(),
            'partners' => Partner::find()->where(['active' => 1, 'customer_rank' => 1])->all(),
            'products' => Product::find()->where(['active' => 1])->all(),
        ]);
    }
}
