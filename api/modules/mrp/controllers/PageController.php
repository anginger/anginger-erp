<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\mrp\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\MrpBom;
use anginger\models\MrpBomLine;
use anginger\models\MrpWorkOrder;
use anginger\models\Product;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $boms = [];
        foreach (MrpBom::find()->orderBy(['created_time' => SORT_DESC])->all() as $b) {
            $boms[] = array_merge($b->toArray(), ['lines' => MrpBomLine::find()->where(['bom_uuid' => $b->uuid])->all()]);
        }
        return $this->render('index', [
            'boms' => $boms,
            'work_orders' => MrpWorkOrder::find()->orderBy(['created_time' => SORT_DESC])->all(),
            'products' => Product::find()->where(['active' => 1])->all(),
        ]);
    }
}
