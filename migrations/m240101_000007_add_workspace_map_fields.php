<?php

use yii\db\Migration;

class m240101_000007_add_workspace_map_fields extends Migration
{
    public function safeUp(): void
    {
        $table = '{{%workspaces}}';
        $schema = $this->db->getTableSchema('workspaces', true);
        if ($schema && isset($schema->columns['map_row'])) {
            return;
        }

        $this->addColumn($table, 'has_power_outlet', $this->boolean()->notNull()->defaultValue(true));
        $this->addColumn($table, 'has_window', $this->boolean()->notNull()->defaultValue(false));
        $this->addColumn($table, 'map_row', $this->integer()->notNull()->defaultValue(1));
        $this->addColumn($table, 'map_col', $this->integer()->notNull()->defaultValue(1));

        $positions = [
            1 => [1, 1],
            2 => [1, 2],
            3 => [2, 1],
            4 => [2, 2],
        ];
        foreach ($positions as $id => $pos) {
            $this->update($table, [
                'map_row' => $pos[0],
                'map_col' => $pos[1],
                'has_power_outlet' => 1,
                'has_window' => ($id % 2 === 1) ? 1 : 0,
            ], ['id' => $id]);
        }
    }

    public function safeDown(): void
    {
        $table = '{{%workspaces}}';
        $schema = $this->db->getTableSchema('workspaces', true);
        if (!$schema || !isset($schema->columns['map_row'])) {
            return;
        }
        $this->dropColumn($table, 'has_power_outlet');
        $this->dropColumn($table, 'has_window');
        $this->dropColumn($table, 'map_row');
        $this->dropColumn($table, 'map_col');
    }
}
