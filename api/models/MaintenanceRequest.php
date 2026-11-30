<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $display_name
 * @property mixed $equipment
 * @property mixed $partner_uuid
 * @property mixed $priority
 * @property mixed $assignee_uuid
 * @property mixed $state
 * @property mixed $description
 * @property int $created_time
 */
class MaintenanceRequest extends ActiveRecord
{
    public static function tableName(): string { return 'maintenance_requests'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['display_name'], 'required'],
            [['display_name'], 'string'],
            [['equipment'], 'string'],
            [['partner_uuid'], 'string'],
            [['priority'], 'string'],
            [['assignee_uuid'], 'string'],
            [['state'], 'string'],
            [['description'], 'string'],
        ];
    }
}
