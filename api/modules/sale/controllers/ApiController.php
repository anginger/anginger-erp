<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * JSON API for sale orders, mounted under /api/sale.
 *
 * Extra actions beyond CRUD:
 *   POST /api/sale/confirm {uuid}  -> lock order, create outgoing picking + draft invoice
 *   POST /api/sale/cancel  {uuid}  -> cancel a draft/sent order
 */

namespace anginger\modules\sale\controllers;

use anginger\controllers\BaseController;
use anginger\models\AccountMove;
use anginger\models\AccountMoveLine;
use anginger\models\Partner;
use anginger\models\Product;
use anginger\models\SaleOrder;
use anginger\models\SaleOrderLine;
use anginger\models\StockLocation;
use anginger\models\StockMove;
use anginger\models\StockPicking;
use Ramsey\Uuid\Uuid;
use Yii;
use yii\db\IntegrityException;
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

    /** GET /api/sale/all — all orders with their lines. */
    public function actionAll(): Response
    {
        $orders = SaleOrder::find()->orderBy(['created_time' => SORT_DESC])->all();
        $out = [];
        foreach ($orders as $o) {
            $out[] = $this->serialize($o);
        }
        return $this->asJson($out);
    }

    /** GET /api/sale?uuid=… — one order with lines. */
    public function actionIndex(): Response
    {
        $request = Yii::$app->request;
        switch ($request->method) {
            case 'GET':
                $uuid = $request->getQueryParam('uuid');
                if (!is_scalar($uuid) || $uuid === '') {
                    return $this->badRequest();
                }
                $order = SaleOrder::findOne(['uuid' => (string)$uuid]);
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
                $order = is_scalar($uuid) ? SaleOrder::findOne(['uuid' => (string)$uuid]) : null;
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
                $order = is_scalar($uuid) ? SaleOrder::findOne(['uuid' => (string)$uuid]) : null;
                if ($order === null) {
                    return $this->notFound();
                }
                if ($order->state !== 'draft') {
                    Yii::$app->response->setStatusCode(409);
                    return $this->asJson(['message' => 'only draft orders can be deleted']);
                }
                SaleOrderLine::deleteAll(['order_uuid' => $order->uuid]);
                $order->delete();
                return $this->emptyResponse(204);
        }
        return $this->badRequest();
    }

    /** POST /api/sale/confirm {uuid} — confirm quotation -> sale order, create picking + draft invoice. */
    public function actionConfirm(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $order = is_scalar($uuid) ? SaleOrder::findOne(['uuid' => (string)$uuid]) : null;
        if ($order === null) {
            return $this->notFound();
        }
        if (!in_array($order->state, ['draft', 'sent'], true)) {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'order already confirmed or cancelled']);
        }
        $lines = SaleOrderLine::find()->where(['order_uuid' => $order->uuid])->all();
        if (!$lines) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'order has no lines']);
        }

        $tx = Yii::$app->db->beginTransaction();
        try {
            $order->state = 'sale';
            $order->save(false);

            // outgoing picking WH/Stock -> 客戶
            $stock = StockLocation::findOne(['display_name' => 'WH/Stock']);
            $customer = StockLocation::findOne(['type' => 'customer']);
            $picking = new StockPicking();
            $picking->uuid = Uuid::uuid7()->toString();
            $picking->name = $this->nextName('WH/OUT/', 'stock_pickings', 'name');
            $picking->type = 'outgoing';
            $picking->state = 'confirmed';
            $picking->partner_uuid = $order->partner_uuid;
            $picking->sale_uuid = $order->uuid;
            $picking->location_src_id = $stock?->_id;
            $picking->location_dest_id = $customer?->_id;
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
                $move->location_src_id = $stock?->_id;
                $move->location_dest_id = $customer?->_id;
                $move->save(false);
            }
            $order->picking_uuid = $picking->uuid;

            // draft customer invoice
            $invoice = new AccountMove();
            $invoice->uuid = Uuid::uuid7()->toString();
            $invoice->name = $this->nextName('INV/' . date('Y') . '/', 'account_moves', 'name');
            $invoice->type = 'out_invoice';
            $invoice->state = 'draft';
            $invoice->partner_uuid = $order->partner_uuid;
            $invoice->sale_uuid = $order->uuid;
            $invoice->invoice_date = time();
            $invoice->amount_untaxed = $order->amount_untaxed;
            $invoice->amount_tax = $order->amount_tax;
            $invoice->amount_total = $order->amount_total;
            $partner = Partner::findOne(['uuid' => $order->partner_uuid]);
            $invoice->tw_tax_id = $partner?->vat ?? '';
            $invoice->created_time = time();
            $invoice->save(false);
            if ((int)$order->shipping_cost > 0) {
                $sl = new AccountMoveLine();
                $sl->move_uuid = $invoice->uuid;
                $sl->product_uuid = null;
                $sl->display_name = '運費';
                $sl->qty = 1;
                $sl->price_unit = (int)$order->shipping_cost;
                $sl->tax_rate = 5;
                $sl->price_subtotal = (int)$order->shipping_cost;
                $sl->save(false);
            }
            foreach ($lines as $line) {
                $ml = new AccountMoveLine();
                $ml->move_uuid = $invoice->uuid;
                $ml->product_uuid = $line->product_uuid;
                $ml->display_name = $line->display_name;
                $ml->qty = $line->qty;
                $ml->price_unit = $line->price_unit;
                $ml->tax_rate = $line->tax_rate;
                $ml->price_subtotal = $line->price_subtotal;
                $ml->save(false);
            }
            $order->invoice_uuid = $invoice->uuid;
            $order->save(false);

            $tx->commit();
            return $this->asJson($this->serialize($order));
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::error('sale confirm failed: ' . $e->getMessage());
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'confirm failed']);
        }
    }

    /** POST /api/sale/cancel {uuid} */
    public function actionCancel(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $order = is_scalar($uuid) ? SaleOrder::findOne(['uuid' => (string)$uuid]) : null;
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

    /**
     * Create or update an order (with lines) from the request body.
     * Returns null when validation fails.
     */
    private function buildOrder(array $form, ?SaleOrder $order = null): ?SaleOrder
    {
        $partner = Partner::findOne(['uuid' => (string)($form['partner_uuid'] ?? '')]);
        if ($partner === null) {
            return null;
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            $new = $order === null;
            if ($new) {
                $order = new SaleOrder();
                $order->uuid = Uuid::uuid7()->toString();
                $order->name = $this->nextName('SO', 'sale_orders', 'name');
                $order->state = 'draft';
                $order->order_date = time();
                $order->created_time = time();
            }
            $order->partner_uuid = $partner->uuid;
            $order->note = (string)($form['note'] ?? '');
            $order->carrier_id = isset($form['carrier_id']) && $form['carrier_id'] !== '' ? intval($form['carrier_id']) : null;
            $order->shipping_cost = isset($form['shipping_cost']) ? intval($form['shipping_cost']) : 0;

            SaleOrderLine::deleteAll(['order_uuid' => $order->uuid]);
            $untaxed = 0;
            $tax = 0;
            foreach ($form['lines'] as $l) {
                $product = Product::findOne(['uuid' => (string)($l['product_uuid'] ?? '')]);
                if ($product === null) {
                    $tx->rollBack();
                    return null;
                }
                $qty = (float)($l['qty'] ?? 1);
                $price = (int)($l['price_unit'] ?? $product->sell_value);
                $taxRate = (int)($l['tax_rate'] ?? 5);
                $subtotal = (int)round($qty * $price);
                $line = new SaleOrderLine();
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
            $order->amount_total = $untaxed + $tax + $order->shipping_cost;
            $order->save(false);
            $tx->commit();
            return $order;
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::error('buildOrder failed: ' . $e->getMessage());
            return null;
        }
    }

    private function serialize(SaleOrder $order): array
    {
        $lines = [];
        foreach (SaleOrderLine::find()->where(['order_uuid' => $order->uuid])->all() as $l) {
            $lines[] = $l->toArray();
        }
        return array_merge($order->toArray(), [
            'state_label' => SaleOrder::STATES[$order->state] ?? $order->state,
            'lines' => $lines,
        ]);
    }

    /** Sequential document number, e.g. SO0001 / INV/2026/0001. */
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
