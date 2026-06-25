<?php

use app\models\User;
use app\models\Workspace;
use yii\db\Migration;

class m240101_000006_seed_data extends Migration
{
    public function safeUp(): void
    {
        $time = time();

        $this->insert('{{%users}}', [
            'username' => 'admin',
            'email' => 'admin@coworking.local',
            'password_hash' => Yii::$app->security->generatePasswordHash('admin123'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => User::ROLE_ADMIN,
            'created_at' => $time,
            'updated_at' => $time,
        ]);

        $this->insert('{{%users}}', [
            'username' => 'user',
            'email' => 'user@coworking.local',
            'password_hash' => Yii::$app->security->generatePasswordHash('user123'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => User::ROLE_USER,
            'created_at' => $time,
            'updated_at' => $time,
        ]);

        $workspaces = [
            ['Опен-спейс «Солнце»', Workspace::TYPE_OPEN_SPACE, 'Светлое пространство с высокими потолками', 20, 2, 55.751244, 37.618423],
            ['Стол №12', Workspace::TYPE_FIXED_DESK, 'Фиксированное рабочее место у окна', 1, 3, 55.752244, 37.619423],
            ['Переговорная «Волна»', Workspace::TYPE_MEETING_ROOM, 'Комната на 8 человек с проектором', 8, 4, 55.753244, 37.620423],
            ['Офис «Старт»', Workspace::TYPE_OFFICE, 'Закрытый офис для команды до 6 человек', 6, 5, 55.754244, 37.621423],
        ];

        foreach ($workspaces as $w) {
            $this->insert('{{%workspaces}}', [
                'name' => $w[0],
                'type' => $w[1],
                'description' => $w[2],
                'capacity' => $w[3],
                'floor' => $w[4],
                'latitude' => $w[5],
                'longitude' => $w[6],
                'is_active' => 1,
                'created_at' => $time,
                'updated_at' => $time,
            ]);
        }

        $tariffs = [
            [Workspace::TYPE_OPEN_SPACE, 'Опен-спейс стандарт', 300, 2000],
            [Workspace::TYPE_FIXED_DESK, 'Фиксированный стол', 500, 3500],
            [Workspace::TYPE_MEETING_ROOM, 'Переговорная', 800, 5000],
            [Workspace::TYPE_OFFICE, 'Офис', 1500, 10000],
        ];

        foreach ($tariffs as $t) {
            $this->insert('{{%tariffs}}', [
                'workspace_type' => $t[0],
                'name' => $t[1],
                'price_per_hour' => $t[2],
                'price_per_day' => $t[3],
                'description' => 'Базовый тариф',
            ]);
        }
    }

    public function safeDown(): void
    {
        $this->delete('{{%payments}}');
        $this->delete('{{%bookings}}');
        $this->delete('{{%tariffs}}');
        $this->delete('{{%workspaces}}');
        $this->delete('{{%users}}');
    }
}
