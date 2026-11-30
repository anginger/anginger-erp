<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\calendar\controllers;

use anginger\controllers\ResourceController;
use anginger\models\CalendarEvent;
use yii\db\ActiveRecord;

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
        return CalendarEvent::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['display_name', 'start_time', 'end_time'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'display_name', 'start_time', 'end_time'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new CalendarEvent();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var CalendarEvent $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('start_time', $form)) { $model->start_time = intval($form['start_time']); }
                if (array_key_exists('end_time', $form)) { $model->end_time = intval($form['end_time']); }
                if (array_key_exists('all_day', $form)) { $model->all_day = intval($form['all_day']); }
                if (array_key_exists('location', $form)) { $model->location = is_scalar($form['location']) ? (string)$form['location'] : null; }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }
}
