<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * JSON API for stock pickings, mounted under /api/stock.
 *
 * Extra actions:
 *   POST /api/stock/validate {uuid} -> mark picking done, apply qty to products.remain_amount
 *   POST /api/stock/cancel   {uuid}
 *   GET  /api/stock/locations       -> stock locations
 */

namespace anginger\modules\stock\controllers;

use anginger\controllers\BaseController;
use anginger\models\Product;
use anginger\models\StockLocation;
use anginger\models\StockMove;
use anginger\models\StockPicking;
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
                    'all' => ['GET'],
                    'locations' => ['GET'],
                    'validate' => ['POST'],
                    'cancel' => ['POST'],
                ],
            ],
        ]);
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (!$this->requireAdmin()) {
            return false;
        }
        return true;
    }

    /** GET /api/stock/all — pickings with moves. */
    public function actionAll(): Response
    {
        $out = [];
        foreach (StockPicking::find()->orderBy(['created_time' => SORT_DESC])->all() as $p) {
            $out[] = $this->serialize($p);
        }
        return $this->asJson($out);
    }

    /** GET /api/stock/locations */
    public function actionLocations(): Response
    {
        return $this->asJson(StockLocation::find()->where(['active' => 1])->orderBy(['_id' => SORT_ASC])->all());
    }

    /** POST /api/stock/validate {uuid} — validate picking: apply stock moves to product quantities. */
    public function actionValidate(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $picking = is_scalar($uuid) ? StockPicking::findOne(['uuid' => (string)$uuid]) : null;
        if ($picking === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'not found']);
        }
        if ($picking->state === 'done') {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'already done']);
        }
        if ($picking->state === 'cancel') {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'cancelled']);
        }
        $moves = StockMove::find()->where(['picking_uuid' => $picking->uuid])->all();
        if (!$moves) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'picking has no moves']);
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            foreach ($moves as $move) {
                $move->qty_done = $move->qty;
                $move->state = 'done';
                $move->save(false);
                $product = Product::findOne(['uuid' => $move->product_uuid]);
                if ($product !== null) {
                    if ($picking->type === 'outgoing') {
                        $product->remain_amount = (int)($product->remain_amount - $move->qty);
                    } elseif ($picking->type === 'incoming') {
                        $product->remain_amount = (int)($product->remain_amount + $move->qty);
                    }
                    $product->save(false);
                }
            }
            $picking->state = 'done';
            $picking->save(false);
            $tx->commit();
            return $this->asJson($this->serialize($picking));
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::error('stock validate failed: ' . $e->getMessage());
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'validate failed']);
        }
    }

    /** POST /api/stock/cancel {uuid} */
    public function actionCancel(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $picking = is_scalar($uuid) ? StockPicking::findOne(['uuid' => (string)$uuid]) : null;
        if ($picking === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'not found']);
        }
        if ($picking->state === 'done') {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'cannot cancel a done picking']);
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            StockMove::updateAll(['state' => 'cancel'], ['picking_uuid' => $picking->uuid]);
            $picking->state = 'cancel';
            $picking->save(false);
            $tx->commit();
            return $this->asJson($this->serialize($picking));
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'cancel failed']);
        }
    }

    private function serialize(StockPicking $picking): array
    {
        $moves = [];
        foreach (StockMove::find()->where(['picking_uuid' => $picking->uuid])->all() as $m) {
            $moves[] = $m->toArray();
        }
        return array_merge($picking->toArray(), [
            'state_label' => StockPicking::STATES[$picking->state] ?? $picking->state,
            'moves' => $moves,
        ]);
    }
}
