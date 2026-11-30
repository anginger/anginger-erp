<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * Barcode lookup API: find product by default_code / uuid.
 *   GET /api/barcode/lookup?code=ABC123
 */

namespace anginger\modules\barcode\controllers;

use anginger\controllers\BaseController;
use anginger\models\Product;
use Yii;
use yii\web\Response;

class ApiController extends BaseController
{
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        return $this->requireAdmin();
    }

    public function actionLookup(): Response
    {
        $code = (string)Yii::$app->request->getQueryParam('code', '');
        if ($code === '') {
            Yii::$app->response->setStatusCode(400);
            return $this->asJson(['message' => 'missing code']);
        }
        $p = Product::findOne(['default_code' => $code]);
        if ($p === null) {
            $p = Product::findOne(['uuid' => $code]);
        }
        if ($p === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'not found']);
        }
        return $this->asJson($p);
    }
}
