<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\shop\controllers;

use anginger\controllers\BaseController;
use anginger\models\Partner;
use anginger\models\Product;
use anginger\models\SaleOrder;
use anginger\models\SaleOrderLine;
use anginger\models\ShopCart;
use anginger\models\ShopCartLine;
use anginger\models\User;
use Ramsey\Uuid\Uuid;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * eCommerce API, mounted under /api/shop.
 *   GET  /api/shop/cart              -> current user open cart with lines
 *   POST /api/shop/cart-add          {product_uuid, qty}
 *   POST /api/shop/checkout          {partner_uuid?} -> convert cart to sale order (draft)
 */
class ApiController extends BaseController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['cart' => ['GET'], 'cart-add' => ['POST'], 'checkout' => ['POST']]],
        ]);
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        return $this->requireLogin();
    }

    private function openCart(): ShopCart
    {
        $identity = Yii::$app->user->identity;
        $uid = $identity instanceof User ? $identity->uuid : '';
        $cart = ShopCart::findOne(['user_uuid' => $uid, 'state' => 'open']);
        if ($cart === null) {
            $cart = new ShopCart();
            $cart->uuid = Uuid::uuid7()->toString();
            $cart->user_uuid = $uid;
            $cart->state = 'open';
            $cart->created_time = time();
            $cart->save(false);
        }
        return $cart;
    }

    public function actionCart(): Response
    {
        $cart = $this->openCart();
        return $this->asJson(array_merge($cart->toArray(), [
            'lines' => ShopCartLine::find()->where(['cart_uuid' => $cart->uuid])->all(),
        ]));
    }

    public function actionCartAdd(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $product = Product::findOne(['uuid' => (string)($f['product_uuid'] ?? '')]);
        if ($product === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'product not found']);
        }
        $cart = $this->openCart();
        $line = ShopCartLine::findOne(['cart_uuid' => $cart->uuid, 'product_uuid' => $product->uuid]);
        if ($line === null) {
            $line = new ShopCartLine();
            $line->cart_uuid = $cart->uuid;
            $line->product_uuid = $product->uuid;
            $line->display_name = $product->display_name;
            $line->qty = 0;
            $line->price_unit = $product->sell_value;
        }
        $line->qty = (float)$line->qty + (float)($f['qty'] ?? 1);
        $line->save(false);
        return $this->actionCart();
    }

    /** POST /api/shop/checkout — convert cart to a draft sale order. */
    public function actionCheckout(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $cart = $this->openCart();
        $lines = ShopCartLine::find()->where(['cart_uuid' => $cart->uuid])->all();
        if (!$lines) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'cart is empty']);
        }
        $partnerUuid = !empty($f['partner_uuid']) ? (string)$f['partner_uuid'] : null;
        if ($partnerUuid === null) {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'partner_uuid required']);
        }
        $tx = Yii::$app->db->beginTransaction();
        try {
            $order = new SaleOrder();
            $order->uuid = Uuid::uuid7()->toString();
            $t = Yii::$app->db->quoteTableName('sale_orders');
            $last = Yii::$app->db->createCommand("SELECT name FROM $t WHERE name LIKE :p ORDER BY name DESC LIMIT 1")
                ->bindValue(':p', 'SO%')->queryScalar();
            $order->name = 'SO' . str_pad((string)((is_string($last) ? (int)substr($last, 2) + 1 : 1)), 4, '0', STR_PAD_LEFT);
            $order->partner_uuid = $partnerUuid;
            $order->state = 'sent';
            $order->order_date = time();
            $order->created_time = time();
            $untaxed = 0; $tax = 0;
            foreach ($lines as $l) {
                $subtotal = (int)round($l->qty * $l->price_unit);
                $sl = new SaleOrderLine();
                $sl->order_uuid = $order->uuid;
                $sl->product_uuid = $l->product_uuid;
                $sl->display_name = $l->display_name;
                $sl->qty = $l->qty;
                $sl->price_unit = $l->price_unit;
                $sl->tax_rate = 5;
                $sl->price_subtotal = $subtotal;
                $sl->save(false);
                $untaxed += $subtotal;
                $tax += (int)round($subtotal * 5 / 100);
            }
            $order->amount_untaxed = $untaxed;
            $order->amount_tax = $tax;
            $order->amount_total = $untaxed + $tax;
            $order->save(false);
            $cart->state = 'ordered';
            $cart->sale_uuid = $order->uuid;
            $cart->save(false);
            $tx->commit();
            Yii::$app->response->setStatusCode(201);
            return $this->asJson($order);
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'checkout failed']);
        }
    }
}
