<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Stock picking / transfer model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property string $name
 * @property string $type
 * @property string $state
 * @property string|null $partner_uuid
 * @property string|null $sale_uuid
 * @property string|null $purchase_uuid
 * @property int|null $location_src_id
 * @property int|null $location_dest_id
 * @property int $scheduled_date
 * @property int $created_time
 */
class StockPicking extends ActiveRecord
{
    public static function tableName(): string { return 'stock_pickings'; }

    public const STATES = ['draft' => '草稿', 'waiting' => '等待', 'confirmed' => '已確認', 'assigned' => '已備貨', 'done' => '完成', 'cancel' => '已取消'];

    public function rules(): array
    {
        return [
            [['uuid', 'name', 'type'], 'required'],
            [['uuid', 'partner_uuid', 'sale_uuid', 'purchase_uuid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 32],
            [['type'], 'in', 'range' => ['incoming', 'outgoing', 'internal']],
            [['state'], 'in', 'range' => array_keys(self::STATES)],
            [['location_src_id', 'location_dest_id', 'scheduled_date', 'created_time'], 'integer'],
        ];
    }

    public function getMoves()
    {
        return $this->hasMany(StockMove::class, ['picking_uuid' => 'uuid']);
    }
}
