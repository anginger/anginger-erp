<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\mailing\controllers;

use anginger\controllers\ResourceController;
use anginger\models\MailingCampaign;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Response;
use Yii;
use anginger\models\MailingRecipient;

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
        return MailingCampaign::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['display_name'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'display_name'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new MailingCampaign();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var MailingCampaign $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('subject', $form)) { $model->subject = is_scalar($form['subject']) ? (string)$form['subject'] : null; }
                if (array_key_exists('body', $form)) { $model->body = is_scalar($form['body']) ? (string)$form['body'] : null; }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('sent_count', $form)) { $model->sent_count = intval($form['sent_count']); }
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['send' => ['POST'], 'recipients' => ['GET', 'POST']]],
        ]);
    }

    public function actionSend(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $c = \anginger\models\MailingCampaign::findOne(['uuid' => (string)($f['uuid'] ?? '')]);
        if ($c === null) { Yii::$app->response->setStatusCode(404); return $this->asJson(['message' => 'not found']); }
        if ($c->state === 'sent') { Yii::$app->response->setStatusCode(409); return $this->asJson(['message' => 'already sent']); }
        $n = MailingRecipient::updateAll(['state' => 'sent'], ['campaign_uuid' => $c->uuid, 'state' => 'pending']);
        $c->state = 'sent';
        $c->sent_count = (int)$n;
        $c->save(false);
        return $this->asJson($c);
    }

    public function actionRecipients(): Response
    {
        $r = Yii::$app->request;
        if ($r->method === 'GET') {
            return $this->asJson(MailingRecipient::find()->where(['campaign_uuid' => (string)$r->getQueryParam('campaign_uuid', '')])->all());
        }
        $f = $r->getBodyParams();
        $m = new MailingRecipient();
        $m->campaign_uuid = (string)($f['campaign_uuid'] ?? '');
        $m->partner_uuid = !empty($f['partner_uuid']) ? (string)$f['partner_uuid'] : null;
        $m->email = (string)($f['email'] ?? '');
        $m->state = 'pending';
        if (!$m->save()) { Yii::$app->response->setStatusCode(400); return $this->asJson(['message' => 'validation failed']); }
        Yii::$app->response->setStatusCode(201);
        return $this->asJson($m);
    }
}
