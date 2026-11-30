<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. CRM lead / opportunity model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property string $display_name
 * @property string|null $partner_uuid
 * @property string $stage
 * @property int $probability
 * @property int $expected_revenue
 * @property string|null $user_uuid
 * @property string $next_action
 * @property string $description
 * @property int $active
 * @property int $created_time
 */
class CrmLead extends ActiveRecord
{
    public static function tableName(): string { return 'crm_leads'; }

    public const STAGES = ['new' => '新進', 'qualified' => '已確認', 'proposition' => '報價中', 'won' => '已贏得', 'lost' => '已失敗'];

    public function rules(): array
    {
        return [
            [['uuid', 'display_name'], 'required'],
            [['uuid', 'partner_uuid', 'user_uuid'], 'string', 'max' => 36],
            [['display_name'], 'string', 'max' => 128],
            [['stage'], 'in', 'range' => array_keys(self::STAGES)],
            [['probability', 'expected_revenue', 'active', 'created_time'], 'integer'],
            [['next_action'], 'string', 'max' => 255],
            [['description'], 'string'],
        ];
    }
}
