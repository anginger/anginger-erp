<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * POS API, mounted under /api/pos.
 *
 *   GET  /api/pos/all            -> orders with lines + open session
 *   POST /api/pos/session        -> open a register session (POS/0001)
 *   POST /api/pos/session-close  {uuid} -> close session
 *   POST /api/pos/order          {session_uuid, partner_uuid?, lines:[...]} -> draft order
 *   POST /api/pos/pay            {uuid} -> pay: create outgoing picking + posted invoice
 */

namespace anginger\modules\pos\controllers;

use anginger\controllers\BaseController;
use anginger\models\AccountMove;
use anginger\models\AccountMoveLine;
use anginger\models\Partner;
use anginger\models\PosOrder;
use anginger\models\PosOrderLine;
use anginger\models\PosSession;
use anginger\models\Product;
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
                    'all' => ['GET'], 'session' => ['POST'], 'session-close' => ['POST'],
                    'order' => ['POST'], 'pay' => ['POST'],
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
        $orders = [];
        foreach (PosOrder::find()->orderBy(['created_time' => SORT_DESC])->all() as $o) {
            $lines = PosOrderLine::find()->where(['order_uuid' => $o->uuid])->all();
            $orders[] = array_merge($o->toArray(), ['lines' => $lines]);
        }
        $session = PosSession::find()->where(['state' => 'open'])->orderBy(['opened_time' => SORT_DESC])->one();
        return $this->asJson(['orders' => $orders, 'session' => $session]);
    }

    public function actionSession(): Response
    {
        $open = PosSession::findOne(['state' => 'open']);
        if ($open !== null) {
            return $this->asJson($open);
        }
        $s = new PosSession();
        $s->uuid = Uuid::uuid7()->toString();
        $s->name = $this->nextName('POS/', 'pos_sessions', 'name');
        $s->state = 'open';
        $s->opened_time = time();
        $s->created_time = time();
        $s->save(false);
        return $this->asJson($s);
    }

    public function actionSessionClose(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $s = PosSession::findOne(['uuid' => (string)($f['uuid'] ?? ''), 'state' => 'open']);
        if ($s === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'no open session']);
        }
        $s->state = 'closed';
        $s->closed_time = time();
        $s->save(false);
        return $this->asJson($s);
    }

    public function actionOrder(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $session = PosSession::findOne(['uuid' => (string)($f['session_uuid'] ?? ''), 'state' => 'open']);
        if ($session === null) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'no open session']);
        }
        if (empty($f['lines']) || !is_array($f['lines'])) {
            return $this->badRequest();
        }
        $order = $this->buildOrder($session, $f);
        if ($order === null) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'validation failed']);
        }
        Yii::$app->response->setStatusCode(201);
        return $this->asJson($this->serialize($order));
    }

    /** POST /api/pos/pay — pay order: create outgoing picking + posted invoice. */
    public function actionPay(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $order = PosOrder::findOne(['uuid' => (string)($f['uuid'] ?? '')]);
        if ($order === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'not found']);
        }
        if ($order->state !== 'draft') {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'already paid/cancelled']);
        }
        $lines = PosOrderLine::find()->where(['order_uuid' => $order->uuid])->all();
        if (!$lines) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'order has no lines']);
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            $order->state = 'paid';
            $stock = StockLocation::findOne(['display_name' => 'WH/Stock']);
            $customer = StockLocation::findOne(['type' => 'customer']);
            $picking = new StockPicking();
            $picking->uuid = Uuid::uuid7()->toString();
            $picking->name = $this->nextName('WH/OUT/', 'stock_pickings', 'name');
            $picking->type = 'outgoing';
            $picking->state = 'confirmed';
            $picking->partner_uuid = $order->partner_uuid;
            $picking->location_src_id = $stock?->_id;
            $picking->location_dest_id = $customer?->_id;
            $picking->scheduled_date = time();
            $picking->created_time = time();
            $picking->save(false);
            foreach ($lines as $l) {
                $mv = new StockMove();
                $mv->picking_uuid = $picking->uuid;
                $mv->product_uuid = $l->product_uuid;
                $mv->display_name = $l->display_name;
                $mv->qty = $l->qty;
                $mv->qty_done = 0;
                $mv->state = 'confirmed';
                $mv->location_src_id = $stock?->_id;
                $mv->location_dest_id = $customer?->_id;
                $mv->save(false);
            }
            $order->picking_uuid = $picking->uuid;

            $invoice = new AccountMove();
            $invoice->uuid = Uuid::uuid7()->toString();
            $invoice->name = $this->nextName('INV/' . date('Y') . '/', 'account_moves', 'name');
            $invoice->type = 'out_invoice';
            $invoice->state = 'posted';
            $invoice->partner_uuid = $order->partner_uuid ?: '';
            $invoice->invoice_date = time();
            $invoice->amount_untaxed = $order->amount_untaxed;
            $invoice->amount_tax = $order->amount_tax;
            $invoice->amount_total = $order->amount_total;
            $invoice->payment_state = 'paid';
            $invoice->created_time = time();
            if ($invoice->partner_uuid !== '') {
                $partner = Partner::findOne(['uuid' => $invoice->partner_uuid]);
                $invoice->tw_tax_id = $partner?->vat ?? '';
            }
            $invoice->save(false);
            foreach ($lines as $l) {
                $ml = new AccountMoveLine();
                $ml->move_uuid = $invoice->uuid;
                $ml->product_uuid = $l->product_uuid;
                $ml->display_name = $l->display_name;
                $ml->qty = $l->qty;
                $ml->price_unit = $l->price_unit;
                $ml->tax_rate = 5;
                $ml->price_subtotal = $l->price_subtotal;
                $ml->save(false);
            }
            $order->invoice_uuid = $invoice->uuid;
            $order->save(false);
            $tx->commit();
            return $this->asJson($this->serialize($order));
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'pay failed']);
        }
    }

    private function buildOrder(PosSession $session, array $f): ?PosOrder
    {
        $tx = Yii::$app->db->beginTransaction();
        try {
            $order = new PosOrder();
            $order->uuid = Uuid::uuid7()->toString();
            $order->session_uuid = $session->uuid;
            $order->name = $this->nextName('POS-ORD/', 'pos_orders', 'name');
            $order->partner_uuid = !empty($f['partner_uuid']) ? (string)$f['partner_uuid'] : null;
            $order->state = 'draft';
            $order->created_time = time();
            $untaxed = 0;
            $tax = 0;
            $lines = [];
            foreach ($f['lines'] as $l) {
                $product = Product::findOne(['uuid' => (string)($l['product_uuid'] ?? '')]);
                if ($product === null) { $tx->rollBack(); return null; }
                $qty = (float)($l['qty'] ?? 1);
                $price = (int)($l['price_unit'] ?? $product->sell_value);
                $subtotal = (int)round($qty * $price);
                $line = new PosOrderLine();
                $line->order_uuid = $order->uuid;
                $line->product_uuid = $product->uuid;
                $line->display_name = $product->display_name;
                $line->qty = $qty;
                $line->price_unit = $price;
                $line->price_subtotal = $subtotal;
                $line->save(false);
                $lines[] = $line;
                $untaxed += $subtotal;
                $tax += (int)round($subtotal * 5 / 100);
            }
            if ($untaxed === 0) { $tx->rollBack(); return null; }
            $order->amount_untaxed = $untaxed;
            $order->amount_tax = $tax;
            $order->amount_total = $untaxed + $tax;
            $order->save(false);
            $tx->commit();
            return $order;
        } catch (\Throwable $e) {
            $tx->rollBack();
            return null;
        }
    }

    private function serialize(PosOrder $o): array
    {
        return array_merge($o->toArray(), [
            'lines' => PosOrderLine::find()->where(['order_uuid' => $o->uuid])->all(),
        ]);
    }

    private function nextName(string $prefix, string $table, string $col): string
    {
        $t = Yii::$app->db->quoteTableName($table);
        $last = Yii::$app->db->createCommand(
            "SELECT $col FROM $t WHERE $col LIKE :p ORDER BY $col DESC LIMIT 1"
        )->bindValue(':p', $prefix . '%')->queryScalar();
        $n = (is_string($last)) ? (int)substr($last, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad((string)$n, 4, '0', STR_PAD_LEFT);
    }
}
