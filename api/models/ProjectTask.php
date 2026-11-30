<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $project_uuid
 * @property mixed $display_name
 * @property mixed $stage
 * @property mixed $assignee_uuid
 * @property mixed $priority
 * @property mixed $planned_hours
 * @property mixed $effective_hours
 * @property mixed $deadline
 * @property mixed $description
 * @property int $created_time
 */
class ProjectTask extends ActiveRecord
{
    public static function tableName(): string { return 'project_tasks'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['project_uuid'], 'required'],
            [['display_name'], 'required'],
            [['project_uuid'], 'string'],
            [['display_name'], 'string'],
            [['stage'], 'string'],
            [['assignee_uuid'], 'string'],
            [['priority'], 'string'],
            [['planned_hours'], 'number'],
            [['effective_hours'], 'number'],
            [['deadline'], 'integer'],
            [['description'], 'string'],
        ];
    }
}
