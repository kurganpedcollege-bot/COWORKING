<?php

use yii\db\Migration;

class m240101_000003_create_tariffs_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%tariffs}}', [
            'id' => $this->primaryKey(),
            'workspace_type' => $this->string(32)->notNull(),
            'name' => $this->string(255)->notNull(),
            'price_per_hour' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'price_per_day' => $this->decimal(10, 2)->null(),
            'description' => $this->text()->null(),
        ]);
        $this->createIndex('idx-tariffs-type', '{{%tariffs}}', 'workspace_type');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%tariffs}}');
    }
}
