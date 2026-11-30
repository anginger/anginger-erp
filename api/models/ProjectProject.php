<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $display_name
 * @property mixed $partner_uuid
 * @property mixed $state
 * @property mixed $deadline
 * @property mixed $description
 * @property int $created_time
 */
class ProjectProject extends ActiveRecord
{
    public static function tableName(): string { return 'project_projects'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['display_name'], 'required'],
            [['display_name'], 'string'],
            [['partner_uuid'], 'string'],
            [['state'], 'string'],
            [['deadline'], 'integer'],
            [['description'], 'string'],
        ];
    }
}
