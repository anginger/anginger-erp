<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\discuss\controllers;

use anginger\controllers\ResourceController;
use anginger\models\DiscussChannel;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Response;
use Yii;
use anginger\models\DiscussMessage;
use anginger\models\User;

class ApiController extends ResourceController
{
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        return $this->requireAdmin();
    }

    protected function modelClass(): string
    {
        return DiscussChannel::class;
    }

    protected function pkParam(): string
    {
        return '_id';
    }

    protected function requiredCreateFields(): array
    {
        return ['display_name'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['_id', 'display_name'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new DiscussChannel();
        
        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var DiscussChannel $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['messages' => ['GET'], 'post' => ['POST']]],
        ]);
    }

    public function actionMessages(): Response
    {
        $cid = (int)Yii::$app->request->getQueryParam('channel_id', 0);
        return $this->asJson(DiscussMessage::find()->where(['channel_id' => $cid])->orderBy(['_id' => SORT_ASC])->all());
    }

    public function actionPost(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $identity = Yii::$app->user->identity;
        $m = new DiscussMessage();
        $m->channel_id = (int)($f['channel_id'] ?? 0);
        $m->user_uuid = $identity instanceof User ? $identity->uuid : '';
        $m->body = (string)($f['body'] ?? '');
        $m->created_time = time();
        if (!$m->save()) { Yii::$app->response->setStatusCode(400); return $this->asJson(['message' => 'validation failed', 'errors' => $m->errors]); }
        Yii::$app->response->setStatusCode(201);
        return $this->asJson($m);
    }

}
