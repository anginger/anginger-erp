<?php
/** Copyright 2026 Anginger Platform — Apache-2.0.
 * ERP remaining P1/P2 modules schema: recruitment, mass mailing,
 * eCommerce (shop), PLM (ECO), marketing campaigns.
 */
use yii\db\Migration;

class m260302_000005_erp_p1_remaining extends Migration
{
    public function safeUp()
    {
        $this->createTable('recruit_jobs', [
            '_id' => $this->primaryKey(), 'display_name' => $this->string(128)->notNull(),
            'department' => $this->string(64)->notNull()->defaultValue(''),
            'seats' => $this->integer()->notNull()->defaultValue(1),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'open'", // open|closed
            'description' => $this->text()->notNull()->defaultValue(''),
        ]);
        $this->createTable('recruit_applicants', [
            '_id' => $this->primaryKey(), 'job_id' => $this->integer()->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'email' => $this->string(320)->notNull()->defaultValue(''),
            'phone' => $this->string(50)->notNull()->defaultValue(''),
            'partner_uuid' => $this->string(36)->null(),
            'stage' => "VARCHAR(16) NOT NULL DEFAULT 'new'", // new|screening|interview|offer|hired|refused
            'resume_note' => $this->text()->notNull()->defaultValue(''),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createIndex('idx_ra_job', 'recruit_applicants', 'job_id');

        $this->createTable('mailing_campaigns', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'display_name' => $this->string(128)->notNull(),
            'subject' => $this->string(255)->notNull()->defaultValue(''),
            'body' => $this->text()->notNull()->defaultValue(''),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|sent
            'sent_count' => $this->integer()->notNull()->defaultValue(0),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createTable('mailing_recipients', [
            '_id' => $this->primaryKey(), 'campaign_uuid' => $this->string(36)->notNull(),
            'partner_uuid' => $this->string(36)->null(),
            'email' => $this->string(320)->notNull()->defaultValue(''),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'pending'", // pending|sent
        ]);

        // eCommerce: cart -> sale order; storefront settings minimal
        $this->createTable('shop_carts', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'user_uuid' => $this->string(36)->notNull(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'open'", // open|ordered
            'sale_uuid' => $this->string(36)->null(),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createTable('shop_cart_lines', [
            '_id' => $this->primaryKey(), 'cart_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(10, 4)->notNull()->defaultValue(1),
            'price_unit' => $this->integer()->notNull()->defaultValue(0),
        ]);

        $this->createTable('plm_ecos', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'display_name' => $this->string(128)->notNull(),
            'product_uuid' => $this->string(36)->null(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|in_review|approved|done
            'description' => $this->text()->notNull()->defaultValue(''),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createTable('marketing_campaigns', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'display_name' => $this->string(128)->notNull(),
            'channel' => $this->string(32)->notNull()->defaultValue('email'),
            'budget' => $this->integer()->notNull()->defaultValue(0),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'",
            'description' => $this->text()->notNull()->defaultValue(''),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
    }

    public function safeDown()
    {
        foreach (['marketing_campaigns', 'plm_ecos', 'shop_cart_lines', 'shop_carts',
                  'mailing_recipients', 'mailing_campaigns', 'recruit_applicants', 'recruit_jobs'] as $t) {
            $this->dropTable($t);
        }
    }
}
