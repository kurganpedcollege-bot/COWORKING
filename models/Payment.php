<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $booking_id
 * @property float $amount
 * @property string $status
 * @property string|null $payment_method
 * @property string|null $paid_at
 * @property int $created_at
 */
class Payment extends ActiveRecord
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_REFUNDED = 'refunded';

    public static function tableName(): string
    {
        return '{{%payments}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['booking_id', 'amount', 'status'], 'required'],
            [['booking_id'], 'integer'],
            [['amount'], 'number', 'min' => 0],
            [['paid_at'], 'safe'],
            [['payment_method'], 'string', 'max' => 64],
            ['status', 'in', 'range' => array_keys(self::statusLabels())],
            [['booking_id'], 'exist', 'targetClass' => Booking::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'booking_id' => 'Бронирование',
            'amount' => 'Сумма',
            'status' => 'Статус',
            'payment_method' => 'Способ оплаты',
            'paid_at' => 'Оплачено',
            'created_at' => 'Создано',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Ожидает оплаты',
            self::STATUS_PAID => 'Оплачено',
            self::STATUS_FAILED => 'Ошибка',
            self::STATUS_REFUNDED => 'Возврат',
        ];
    }

    public function getBooking()
    {
        return $this->hasOne(Booking::class, ['id' => 'booking_id']);
    }
}
