<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * Server-rendered stock page (/stock).
 */

namespace anginger\modules\stock\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\StockMove;
use anginger\models\StockPicking;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $pickings = StockPicking::find()->orderBy(['created_time' => SORT_DESC])->all();
        $items = [];
        foreach ($pickings as $p) {
            $items[] = array_merge($p->toArray(), [
                'state_label' => StockPicking::STATES[$p->state] ?? $p->state,
                'moves' => StockMove::find()->where(['picking_uuid' => $p->uuid])->all(),
            ]);
        }
        return $this->render('index', ['items' => $items]);
    }
}
