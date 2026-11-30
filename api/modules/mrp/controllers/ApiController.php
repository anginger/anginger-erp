<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * MRP API: BOMs + work orders, mounted under /api/mrp.
 *
 *   GET  /api/mrp/all            -> boms with lines + work orders
 *   POST /api/mrp/bom            {display_name, product_uuid, qty, lines:[{product_uuid, qty}]}
 *   POST /api/mrp/workorder      {bom_uuid, qty} -> create work order from BOM
 *   POST /api/mrp/produce        {uuid} -> consume components, add finished product to stock
 */

namespace anginger\modules\mrp\controllers;

use anginger\controllers\BaseController;
use anginger\models\MrpBom;
use anginger\models\MrpBomLine;
use anginger\models\MrpWorkOrder;
use anginger\models\Product;
use anginger\models\StockLocation;
use Ramsey\Uuid\Uuid;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Response;

class ApiController extends BaseController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'all' => ['GET'], 'bom' => ['POST'], 'workorder' => ['POST'], 'produce' => ['POST'],
                ],
            ],
        ]);
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        return $this->requireAdmin();
    }

    public function actionAll(): Response
    {
        $boms = [];
        foreach (MrpBom::find()->orderBy(['created_time' => SORT_DESC])->all() as $b) {
            $boms[] = array_merge($b->toArray(), [
                'lines' => MrpBomLine::find()->where(['bom_uuid' => $b->uuid])->all(),
            ]);
        }
        $wos = MrpWorkOrder::find()->orderBy(['created_time' => SORT_DESC])->all();
        return $this->asJson(['boms' => $boms, 'work_orders' => $wos]);
    }

    public function actionBom(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $product = Product::findOne(['uuid' => (string)($f['product_uuid'] ?? '')]);
        if ($product === null || empty($f['display_name']) || empty($f['lines'])) {
            return $this->badRequest();
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            $bom = new MrpBom();
            $bom->uuid = Uuid::uuid7()->toString();
            $bom->display_name = (string)$f['display_name'];
            $bom->product_uuid = $product->uuid;
            $bom->qty = (float)($f['qty'] ?? 1);
            $bom->state = 'active';
            $bom->created_time = time();
            $bom->save(false);
            foreach ($f['lines'] as $l) {
                $cp = Product::findOne(['uuid' => (string)($l['product_uuid'] ?? '')]);
                if ($cp === null) { $tx->rollBack(); Yii::$app->response->setStatusCode(400); return $this->asJson(['message' => 'bad component']); }
                $bl = new MrpBomLine();
                $bl->bom_uuid = $bom->uuid;
                $bl->product_uuid = $cp->uuid;
                $bl->display_name = $cp->display_name;
                $bl->qty = (float)($l['qty'] ?? 1);
                $bl->save(false);
            }
            $tx->commit();
            Yii::$app->response->setStatusCode(201);
            return $this->asJson(array_merge($bom->toArray(), ['lines' => MrpBomLine::find()->where(['bom_uuid' => $bom->uuid])->all()]));
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'create bom failed']);
        }
    }

    public function actionWorkorder(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $bom = MrpBom::findOne(['uuid' => (string)($f['bom_uuid'] ?? '')]);
        if ($bom === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'bom not found']);
        }
        $product = Product::findOne(['uuid' => $bom->product_uuid]);
        $wo = new MrpWorkOrder();
        $wo->uuid = Uuid::uuid7()->toString();
        $wo->bom_uuid = $bom->uuid;
        $wo->product_uuid = $bom->product_uuid;
        $wo->display_name = $product?->display_name ?? '';
        $wo->qty = (float)($f['qty'] ?? $bom->qty);
        $wo->state = 'ready';
        $wo->created_time = time();
        $wo->save(false);
        Yii::$app->response->setStatusCode(201);
        return $this->asJson($wo);
    }

    /** POST /api/mrp/produce — consume BOM components from stock, add finished product. */
    public function actionProduce(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $wo = MrpWorkOrder::findOne(['uuid' => (string)($f['uuid'] ?? '')]);
        if ($wo === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'not found']);
        }
        if ($wo->state === 'done') {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'already done']);
        }
        $bomLines = MrpBomLine::find()->where(['bom_uuid' => $wo->bom_uuid])->all();
        $tx = Yii::$app->db->beginTransaction();
        try {
            $ratio = $wo->qty / max((float)MrpBom::findOne(['uuid' => $wo->bom_uuid])->qty, 0.0001);
            foreach ($bomLines as $bl) {
                $cp = Product::findOne(['uuid' => $bl->product_uuid]);
                if ($cp !== null) {
                    $cp->remain_amount = (int)($cp->remain_amount - $bl->qty * $ratio);
                    $cp->save(false);
                }
            }
            $finished = Product::findOne(['uuid' => $wo->product_uuid]);
            if ($finished !== null) {
                $finished->remain_amount = (int)($finished->remain_amount + $wo->qty);
                $finished->save(false);
            }
            $wo->state = 'done';
            $wo->save(false);
            $tx->commit();
            return $this->asJson($wo);
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'produce failed']);
        }
    }
}
