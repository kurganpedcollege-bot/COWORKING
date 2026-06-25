<?php

use app\models\Workspace;
use yii\db\Migration;

class m240625_100008_expand_workspaces extends Migration
{
    public function safeUp(): void
    {
        $time = time();
        $baseLat = 55.751244;
        $baseLng = 37.618423;

        $newWorkspaces = [
            ['Опен-спейс «Луна»', Workspace::TYPE_OPEN_SPACE, 'Тихая зона с мягким светом и зоной отдыха', 18, 2, $baseLat + 0.001, $baseLng + 0.001, 1, 2, 1, 1],
            ['Стол №1', Workspace::TYPE_FIXED_DESK, 'Рабочее место у прохода, удобно для коротких визитов', 1, 3, $baseLat + 0.002, $baseLng + 0.002, 2, 1, 1, 0],
            ['Стол №2', Workspace::TYPE_FIXED_DESK, 'Стол с видом на атриум', 1, 3, $baseLat + 0.0021, $baseLng + 0.0021, 2, 2, 1, 1],
            ['Стол №3', Workspace::TYPE_FIXED_DESK, 'Компактное место с розеткой и USB-портом', 1, 3, $baseLat + 0.0022, $baseLng + 0.0022, 2, 3, 1, 0],
            ['Стол №4', Workspace::TYPE_FIXED_DESK, 'Угловой стол с дополнительной полкой', 1, 3, $baseLat + 0.0023, $baseLng + 0.0023, 2, 4, 1, 1],
            ['Стол №5', Workspace::TYPE_FIXED_DESK, 'Место в центре зала, рядом с принтером', 1, 3, $baseLat + 0.003, $baseLng + 0.003, 3, 1, 1, 0],
            ['Стол №6', Workspace::TYPE_FIXED_DESK, 'Стол у окна с естественным освещением', 1, 3, $baseLat + 0.0031, $baseLng + 0.0031, 3, 2, 1, 1],
            ['Стол №7', Workspace::TYPE_FIXED_DESK, 'Тихая зона, подходит для сосредоточенной работы', 1, 3, $baseLat + 0.0032, $baseLng + 0.0032, 3, 3, 1, 1],
            ['Стол №8', Workspace::TYPE_FIXED_DESK, 'Стол с регулируемой подставкой для ноутбука', 1, 3, $baseLat + 0.0033, $baseLng + 0.0033, 3, 4, 1, 0],
            ['Стол №9', Workspace::TYPE_FIXED_DESK, 'Место рядом с кофе-зоной', 1, 3, $baseLat + 0.004, $baseLng + 0.004, 4, 1, 1, 0],
            ['Стол №10', Workspace::TYPE_FIXED_DESK, 'Просторный стол с двумя мониторами', 1, 3, $baseLat + 0.0041, $baseLng + 0.0041, 4, 2, 1, 1],
            ['Стол №11', Workspace::TYPE_FIXED_DESK, 'Уединённое место в глубине зала', 1, 3, $baseLat + 0.0042, $baseLng + 0.0042, 4, 3, 1, 1],
            ['Офис «Рост»', Workspace::TYPE_OFFICE, 'Офис на 4 человека с белой доской', 4, 5, $baseLat + 0.005, $baseLng + 0.005, 5, 2, 1, 1],
            ['Офис «Фокус»', Workspace::TYPE_OFFICE, 'Звукоизолированный кабинет для команды до 5 человек', 5, 5, $baseLat + 0.0051, $baseLng + 0.0051, 5, 3, 1, 1],
            ['Офис «Вектор»', Workspace::TYPE_OFFICE, 'Офис с панорамным окном и переговорным столом', 6, 5, $baseLat + 0.0052, $baseLng + 0.0052, 5, 4, 1, 1],
            ['Офис «Пульс»', Workspace::TYPE_OFFICE, 'Компактный офис для стартапа до 4 человек', 4, 5, $baseLat + 0.0053, $baseLng + 0.0053, 5, 5, 1, 0],
        ];

        foreach ($newWorkspaces as $w) {
            $exists = (new \yii\db\Query())
                ->from('{{%workspaces}}')
                ->where(['name' => $w[0]])
                ->exists($this->db);

            if ($exists) {
                continue;
            }

            $this->insert('{{%workspaces}}', [
                'name' => $w[0],
                'type' => $w[1],
                'description' => $w[2],
                'capacity' => $w[3],
                'floor' => $w[4],
                'latitude' => $w[5],
                'longitude' => $w[6],
                'map_row' => $w[7],
                'map_col' => $w[8],
                'has_power_outlet' => $w[9],
                'has_window' => $w[10],
                'is_active' => 1,
                'created_at' => $time,
                'updated_at' => $time,
            ]);
        }

        $mapUpdates = [
            'Опен-спейс «Солнце»' => ['map_row' => 1, 'map_col' => 1, 'has_power_outlet' => 1, 'has_window' => 1],
            'Стол №12' => ['map_row' => 4, 'map_col' => 4, 'has_power_outlet' => 1, 'has_window' => 1],
            'Переговорная «Волна»' => ['map_row' => 1, 'map_col' => 5, 'has_power_outlet' => 1, 'has_window' => 0],
            'Офис «Старт»' => ['map_row' => 5, 'map_col' => 1, 'has_power_outlet' => 1, 'has_window' => 1],
        ];

        foreach ($mapUpdates as $name => $data) {
            $this->update('{{%workspaces}}', $data, ['name' => $name]);
        }
    }

    public function safeDown(): void
    {
        $names = [
            'Опен-спейс «Луна»',
            'Стол №1', 'Стол №2', 'Стол №3', 'Стол №4',
            'Стол №5', 'Стол №6', 'Стол №7', 'Стол №8',
            'Стол №9', 'Стол №10', 'Стол №11',
            'Офис «Рост»', 'Офис «Фокус»', 'Офис «Вектор»', 'Офис «Пульс»',
        ];

        foreach ($names as $name) {
            $ids = (new \yii\db\Query())
                ->select('id')
                ->from('{{%workspaces}}')
                ->where(['name' => $name])
                ->column($this->db);

            if (empty($ids)) {
                continue;
            }

            $this->delete('{{%bookings}}', ['workspace_id' => $ids]);
            $this->delete('{{%workspaces}}', ['id' => $ids]);
        }
    }
}
