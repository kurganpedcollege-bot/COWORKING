<?php

namespace app\models;

use DateTime;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
/**
 * @property int $id
 * @property int $user_id
 * @property int $workspace_id
 * @property string $start_at
 * @property string $end_at
 * @property string $status
 * @property float $total_price
 * @property string|null $notes
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $user
 * @property Workspace $workspace
 * @property Payment|null $payment
 */
class Booking extends ActiveRecord
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';

    public static function tableName(): string
    {
        return '{{%bookings}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function rules(): array
    {
        return [
            [['user_id', 'workspace_id', 'start_at', 'end_at', 'status'], 'required'],
            [['user_id', 'workspace_id'], 'integer'],
            [['start_at', 'end_at'], 'safe'],
            [['total_price'], 'number'],
            [['notes'], 'string'],
            ['status', 'in', 'range' => array_keys(self::statusLabels())],
            ['status', 'default', 'value' => self::STATUS_PENDING],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            [['workspace_id'], 'exist', 'targetClass' => Workspace::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'workspace_id' => 'Пространство',
            'start_at' => 'Начало',
            'end_at' => 'Окончание',
            'status' => 'Статус',
            'total_price' => 'Сумма',
            'notes' => 'Комментарий',
            'created_at' => 'Создано',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Ожидает',
            self::STATUS_CONFIRMED => 'Подтверждено',
            self::STATUS_CANCELLED => 'Отменено',
            self::STATUS_COMPLETED => 'Завершено',
        ];
    }

    public static function activeStatuses(): array
    {
        return [self::STATUS_PENDING, self::STATUS_CONFIRMED];
    }

    public function getStatusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getWorkspace()
    {
        return $this->hasOne(Workspace::class, ['id' => 'workspace_id']);
    }

    public function getPayment()
    {
        return $this->hasOne(Payment::class, ['booking_id' => 'id']);
    }

    public static function hasConflict(int $workspaceId, string $startAt, string $endAt, ?int $excludeId = null): bool
    {
        $query = static::find()
            ->where(['workspace_id' => $workspaceId])
            ->andWhere(['status' => self::activeStatuses()])
            ->andWhere(['<', 'start_at', $endAt])
            ->andWhere(['>', 'end_at', $startAt]);

        if ($excludeId !== null) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->exists();
    }

    public function canCancel(): bool
    {
        if (!in_array($this->status, self::activeStatuses(), true)) {
            return false;
        }
        $start = new DateTime($this->start_at);
        $now = new DateTime();
        $diff = $start->getTimestamp() - $now->getTimestamp();

        return $diff >= 3600;
    }

    public function isPast(): bool
    {
        return (new DateTime($this->end_at)) < new DateTime();
    }

    public function markCompletedIfPast(): void
    {
        if ($this->status === self::STATUS_CONFIRMED && $this->isPast()) {
            $this->status = self::STATUS_COMPLETED;
            $this->save(false, ['status', 'updated_at']);
        }
    }
}
