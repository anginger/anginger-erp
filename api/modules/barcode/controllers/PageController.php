<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\barcode\controllers;

use anginger\controllers\PageBaseController;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        return $this->render('index', []);
    }
}
