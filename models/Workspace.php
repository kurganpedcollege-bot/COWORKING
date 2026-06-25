<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $description
 * @property int $capacity
 * @property int|null $floor
 * @property float|null $latitude
 * @property float|null $longitude
 * @property bool $has_power_outlet
 * @property bool $has_window
 * @property int $map_row
 * @property int $map_col
 * @property int $is_active
 * @property int $created_at
 * @property int $updated_at
 */
class Workspace extends ActiveRecord
{
    public const TYPE_OPEN_SPACE = 'open-space';
    public const TYPE_FIXED_DESK = 'fixed-desk';
    public const TYPE_MEETING_ROOM = 'meeting-room';
    public const TYPE_OFFICE = 'office';

    public static function tableName(): string
    {
        return '{{%workspaces}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['name', 'type', 'capacity'], 'required'],
            [['description'], 'string'],
            [['capacity', 'floor', 'map_row', 'map_col', 'is_active'], 'integer'],
            [['has_power_outlet', 'has_window'], 'boolean'],
            [['latitude', 'longitude'], 'number'],
            [['name'], 'string', 'max' => 255],
            ['type', 'in', 'range' => array_keys(self::typeLabels())],
            ['is_active', 'default', 'value' => 1],
            ['is_active', 'boolean'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'type' => 'Тип',
            'description' => 'Описание',
            'capacity' => 'Вместимость',
            'floor' => 'Этаж',
            'has_power_outlet' => 'Розетка',
            'has_window' => 'Окно',
            'map_row' => 'Строка на схеме',
            'map_col' => 'Колонка на схеме',
            'latitude' => 'Широта',
            'longitude' => 'Долгота',
            'is_active' => 'Активно',
            'created_at' => 'Создано',
        ];
    }

    public static function typeLabels(): array
    {
        return [
            self::TYPE_OPEN_SPACE => 'Опен-спейс',
            self::TYPE_FIXED_DESK => 'Фиксированное место',
            self::TYPE_MEETING_ROOM => 'Переговорная',
            self::TYPE_OFFICE => 'Офис',
        ];
    }

    public function getTypeLabel(): string
    {
        return self::typeLabels()[$this->type] ?? $this->type;
    }

    public function getBookings()
    {
        return $this->hasMany(Booking::class, ['workspace_id' => 'id']);
    }

    public static function activeQuery()
    {
        return static::find()->where(['is_active' => 1]);
    }
}
