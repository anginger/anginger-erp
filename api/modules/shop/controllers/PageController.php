<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\shop\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\Partner;
use anginger\models\Product;
use anginger\models\ShopCart;
use anginger\models\ShopCartLine;

class PageController extends PageBaseController
{
    public bool $requireAdmin = false;

    public function actionIndex(): string
    {
        $products = Product::find()->where(['active' => 1])->orderBy(['display_name' => SORT_ASC])->all();
        $identity = \Yii::$app->user->identity;
        $cart = null;
        $lines = [];
        if ($identity !== null) {
            $cart = ShopCart::findOne(['user_uuid' => $identity->uuid, 'state' => 'open']);
            if ($cart !== null) {
                $lines = ShopCartLine::find()->where(['cart_uuid' => $cart->uuid])->all();
            }
        }
        return $this->render('index', [
            'products' => $products,
            'cart' => $cart,
            'lines' => $lines,
            'partners' => Partner::find()->where(['active' => 1, 'customer_rank' => 1])->all(),
        ]);
    }
}
