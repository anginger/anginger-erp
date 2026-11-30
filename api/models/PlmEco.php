<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $display_name
 * @property mixed $product_uuid
 * @property mixed $state
 * @property mixed $description
 * @property mixed $created_time
 */
class PlmEco extends ActiveRecord
{
    public static function tableName(): string { return 'plm_ecos'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['display_name'], 'string'],
            [['product_uuid'], 'string'],
            [['state'], 'string'],
            [['description'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
