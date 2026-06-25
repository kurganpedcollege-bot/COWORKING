<?php

use yii\db\Migration;

class m240101_000002_create_workspaces_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%workspaces}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'type' => $this->string(32)->notNull(),
            'description' => $this->text()->null(),
            'capacity' => $this->integer()->notNull()->defaultValue(1),
            'floor' => $this->integer()->null(),
            'latitude' => $this->decimal(10, 7)->null(),
            'longitude' => $this->decimal(10, 7)->null(),
            'is_active' => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
        $this->createIndex('idx-workspaces-type', '{{%workspaces}}', 'type');
        $this->createIndex('idx-workspaces-active', '{{%workspaces}}', 'is_active');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%workspaces}}');
    }
}
