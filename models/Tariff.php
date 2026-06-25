<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $workspace_type
 * @property string $name
 * @property float $price_per_hour
 * @property float|null $price_per_day
 * @property string|null $description
 */
class Tariff extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%tariffs}}';
    }

    public function rules(): array
    {
        return [
            [['workspace_type', 'name', 'price_per_hour'], 'required'],
            [['description'], 'string'],
            [['price_per_hour', 'price_per_day'], 'number', 'min' => 0],
            [['name'], 'string', 'max' => 255],
            ['workspace_type', 'in', 'range' => array_keys(Workspace::typeLabels())],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'workspace_type' => 'Тип пространства',
            'name' => 'Название тарифа',
            'price_per_hour' => 'Цена за час',
            'price_per_day' => 'Цена за день',
            'description' => 'Описание',
        ];
    }

    public function getWorkspaceTypeLabel(): string
    {
        return Workspace::typeLabels()[$this->workspace_type] ?? $this->workspace_type;
    }

    public static function findForType(string $type): ?self
    {
        return static::find()->where(['workspace_type' => $type])->orderBy(['id' => SORT_ASC])->one();
    }
}
