<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * JSON API for purchase orders, mounted under /api/purchase.
 *
 * Extra actions:
 *   POST /api/purchase/confirm {uuid} -> lock order, create incoming picking
 *   POST /api/purchase/cancel  {uuid}
 */

namespace anginger\modules\purchase\controllers;

use anginger\controllers\BaseController;
use anginger\models\Partner;
use anginger\models\Product;
use anginger\models\PurchaseOrder;
use anginger\models\PurchaseOrderLine;
use anginger\models\StockLocation;
use anginger\models\StockMove;
use anginger\models\StockPicking;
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
                    'index' => ['GET', 'POST', 'PUT', 'DELETE'],
                    'all' => ['GET'],
                    'confirm' => ['POST'],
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

    public function actionAll(): Response
    {
        $out = [];
        foreach (PurchaseOrder::find()->orderBy(['created_time' => SORT_DESC])->all() as $o) {
            $out[] = $this->serialize($o);
        }
        return $this->asJson($out);
    }

    public function actionIndex(): Response
    {
        $request = Yii::$app->request;
        switch ($request->method) {
            case 'GET':
                $uuid = $request->getQueryParam('uuid');
                if (!is_scalar($uuid) || $uuid === '') {
                    return $this->badRequest();
                }
                $order = PurchaseOrder::findOne(['uuid' => (string)$uuid]);
                return $order !== null ? $this->asJson($this->serialize($order)) : $this->notFound();

            case 'POST':
                $form = $request->getBodyParams();
                if (empty($form['partner_uuid']) || empty($form['lines']) || !is_array($form['lines'])) {
                    return $this->badRequest();
                }
                $order = $this->buildOrder($form);
                if ($order === null) {
                    Yii::$app->response->setStatusCode(400);
                    return $this->asJson(['message' => 'validation failed']);
                }
                Yii::$app->response->setStatusCode(201);
                return $this->asJson($this->serialize($order));

            case 'PUT':
                $form = $request->getBodyParams();
                $uuid = $form['uuid'] ?? null;
                $order = is_scalar($uuid) ? PurchaseOrder::findOne(['uuid' => (string)$uuid]) : null;
                if ($order === null) {
                    return $this->notFound();
                }
                if ($order->state !== 'draft') {
                    Yii::$app->response->setStatusCode(409);
                    return $this->asJson(['message' => 'only draft orders can be edited']);
                }
                $order = $this->buildOrder($form, $order);
                if ($order === null) {
                    Yii::$app->response->setStatusCode(400);
                    return $this->asJson(['message' => 'validation failed']);
                }
                return $this->emptyResponse(204);

            case 'DELETE':
                $uuid = $request->getQueryParam('uuid');
                $order = is_scalar($uuid) ? PurchaseOrder::findOne(['uuid' => (string)$uuid]) : null;
                if ($order === null) {
                    return $this->notFound();
                }
                if ($order->state !== 'draft') {
                    Yii::$app->response->setStatusCode(409);
                    return $this->asJson(['message' => 'only draft orders can be deleted']);
                }
                PurchaseOrderLine::deleteAll(['order_uuid' => $order->uuid]);
                $order->delete();
                return $this->emptyResponse(204);
        }
        return $this->badRequest();
    }

    /** POST /api/purchase/confirm — confirm RFQ -> purchase order, create incoming picking. */
    public function actionConfirm(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $order = is_scalar($uuid) ? PurchaseOrder::findOne(['uuid' => (string)$uuid]) : null;
        if ($order === null) {
            return $this->notFound();
        }
        if (!in_array($order->state, ['draft', 'sent'], true)) {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'order already confirmed or cancelled']);
        }
        $lines = PurchaseOrderLine::find()->where(['order_uuid' => $order->uuid])->all();
        if (!$lines) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'order has no lines']);
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            $order->state = 'purchase';
            $order->save(false);

            $stock = StockLocation::findOne(['display_name' => 'WH/Stock']);
            $supplier = StockLocation::findOne(['type' => 'supplier']);
            $picking = new StockPicking();
            $picking->uuid = Uuid::uuid7()->toString();
            $picking->name = $this->nextName('WH/IN/', 'stock_pickings', 'name');
            $picking->type = 'incoming';
            $picking->state = 'confirmed';
            $picking->partner_uuid = $order->partner_uuid;
            $picking->purchase_uuid = $order->uuid;
            $picking->location_src_id = $supplier?->_id;
            $picking->location_dest_id = $stock?->_id;
            $picking->scheduled_date = time();
            $picking->created_time = time();
            $picking->save(false);
            foreach ($lines as $line) {
                $move = new StockMove();
                $move->picking_uuid = $picking->uuid;
                $move->product_uuid = $line->product_uuid;
                $move->display_name = $line->display_name;
                $move->qty = $line->qty;
                $move->qty_done = 0;
                $move->state = 'confirmed';
                $move->location_src_id = $supplier?->_id;
                $move->location_dest_id = $stock?->_id;
                $move->save(false);
            }
            $order->picking_uuid = $picking->uuid;
            $order->save(false);
            $tx->commit();
            return $this->asJson($this->serialize($order));
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::error('purchase confirm failed: ' . $e->getMessage());
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'confirm failed']);
        }
    }

    public function actionCancel(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $order = is_scalar($uuid) ? PurchaseOrder::findOne(['uuid' => (string)$uuid]) : null;
        if ($order === null) {
            return $this->notFound();
        }
        if (!in_array($order->state, ['draft', 'sent'], true)) {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'cannot cancel a confirmed order']);
        }
        $order->state = 'cancel';
        $order->save(false);
        return $this->asJson($this->serialize($order));
    }

    private function buildOrder(array $form, ?PurchaseOrder $order = null): ?PurchaseOrder
    {
        $partner = Partner::findOne(['uuid' => (string)($form['partner_uuid'] ?? '')]);
        if ($partner === null) {
            return null;
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            if ($order === null) {
                $order = new PurchaseOrder();
                $order->uuid = Uuid::uuid7()->toString();
                $order->name = $this->nextName('PO', 'purchase_orders', 'name');
                $order->state = 'draft';
                $order->order_date = time();
                $order->created_time = time();
            }
            $order->partner_uuid = $partner->uuid;
            $order->note = (string)($form['note'] ?? '');

            PurchaseOrderLine::deleteAll(['order_uuid' => $order->uuid]);
            $untaxed = 0;
            $tax = 0;
            foreach ($form['lines'] as $l) {
                $product = Product::findOne(['uuid' => (string)($l['product_uuid'] ?? '')]);
                if ($product === null) {
                    $tx->rollBack();
                    return null;
                }
                $qty = (float)($l['qty'] ?? 1);
                $price = (int)($l['price_unit'] ?? $product->cost_value);
                $taxRate = (int)($l['tax_rate'] ?? 5);
                $subtotal = (int)round($qty * $price);
                $line = new PurchaseOrderLine();
                $line->order_uuid = $order->uuid;
                $line->product_uuid = $product->uuid;
                $line->display_name = $product->display_name;
                $line->qty = $qty;
                $line->price_unit = $price;
                $line->tax_rate = $taxRate;
                $line->price_subtotal = $subtotal;
                $line->save(false);
                $untaxed += $subtotal;
                $tax += (int)round($subtotal * $taxRate / 100);
            }
            if ($untaxed === 0) {
                $tx->rollBack();
                return null;
            }
            $order->amount_untaxed = $untaxed;
            $order->amount_tax = $tax;
            $order->amount_total = $untaxed + $tax;
            $order->save(false);
            $tx->commit();
            return $order;
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::error('buildOrder failed: ' . $e->getMessage());
            return null;
        }
    }

    private function serialize(PurchaseOrder $order): array
    {
        $lines = [];
        foreach (PurchaseOrderLine::find()->where(['order_uuid' => $order->uuid])->all() as $l) {
            $lines[] = $l->toArray();
        }
        return array_merge($order->toArray(), [
            'state_label' => PurchaseOrder::STATES[$order->state] ?? $order->state,
            'lines' => $lines,
        ]);
    }

    private function nextName(string $prefix, string $table, string $col): string
    {
        $t = Yii::$app->db->quoteTableName($table);
        $last = Yii::$app->db->createCommand(
            "SELECT $col FROM $t WHERE $col LIKE :p ORDER BY $col DESC LIMIT 1"
        )->bindValue(':p', $prefix . '%')->queryScalar();
        $n = 1;
        if (is_string($last)) {
            $n = (int)substr($last, strlen($prefix)) + 1;
        }
        return $prefix . str_pad((string)$n, 4, '0', STR_PAD_LEFT);
    }

}
