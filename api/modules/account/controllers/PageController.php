<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * Server-rendered invoicing page (/account).
 */

namespace anginger\modules\account\controllers;

use anginger\controllers\PageBaseController;
use anginger\models\AccountMove;
use anginger\models\AccountMoveLine;

class PageController extends PageBaseController
{
    public function actionIndex(): string
    {
        $moves = AccountMove::find()->orderBy(['created_time' => SORT_DESC])->all();
        $items = [];
        foreach ($moves as $m) {
            $items[] = array_merge($m->toArray(), [
                'state_label' => AccountMove::STATES[$m->state] ?? $m->state,
                'type_label' => AccountMove::TYPES[$m->type] ?? $m->type,
                'lines' => AccountMoveLine::find()->where(['move_uuid' => $m->uuid])->all(),
            ]);
        }
        return $this->render('index', ['items' => $items]);
    }
}
