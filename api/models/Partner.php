<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Business partner (customer / supplier) model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property string $display_name
 * @property int $is_company
 * @property int $customer_rank
 * @property int $supplier_rank
 * @property string $vat
 * @property string $email
 * @property string $phone
 * @property string $mobile
 * @property string $website
 * @property string $street
 * @property string $city
 * @property string $zip
 * @property string $country
 * @property string $tags
 * @property string $bank_account
 * @property string $note
 * @property int $active
 * @property int $created_time
 */
class Partner extends ActiveRecord
{
    public static function tableName(): string { return 'partners'; }

    public function rules(): array
    {
        return [
            [['uuid', 'display_name'], 'required'],
            [['uuid'], 'string', 'max' => 36],
            [['display_name'], 'string', 'max' => 128],
            [['is_company', 'customer_rank', 'supplier_rank', 'active', 'created_time'], 'integer'],
            [['vat'], 'string', 'max' => 20],
            [['email'], 'string', 'max' => 320],
            [['phone', 'mobile'], 'string', 'max' => 50],
            [['website', 'street'], 'string', 'max' => 255],
            [['city', 'country'], 'string', 'max' => 64],
            [['zip'], 'string', 'max' => 20],
            [['bank_account'], 'string', 'max' => 64],
            [['tags', 'note'], 'string'],
        ];
    }
}
