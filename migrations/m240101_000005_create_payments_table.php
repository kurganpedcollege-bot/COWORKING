<?php

use yii\db\Migration;

class m240101_000005_create_payments_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%payments}}', [
            'id' => $this->primaryKey(),
            'booking_id' => $this->integer()->notNull(),
            'amount' => $this->decimal(10, 2)->notNull(),
            'status' => $this->string(16)->notNull()->defaultValue('pending'),
            'payment_method' => $this->string(64)->null(),
            'paid_at' => $this->dateTime()->null(),
            'created_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey('fk-payments-booking', '{{%payments}}', 'booking_id', '{{%bookings}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-payments-status', '{{%payments}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%payments}}');
    }
}
