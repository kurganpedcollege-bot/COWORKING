<?php

namespace app\models;

use DateTime;
use Yii;
use yii\base\Model;

class BookingForm extends Model
{
    public $workspace_id;
    public $date;
    public $start_time;
    public $end_time;
    public $notes;

    public function rules(): array
    {
        return [
            [['workspace_id', 'date', 'start_time', 'end_time'], 'required'],
            [['workspace_id'], 'integer'],
            [['notes'], 'string'],
            [['workspace_id'], 'exist', 'targetClass' => Workspace::class, 'targetAttribute' => 'id'],
            ['date', 'validateNotPast'],
            ['end_time', 'compare', 'compareAttribute' => 'start_time', 'operator' => '>', 'message' => 'Время окончания должно быть позже начала.'],
            ['workspace_id', 'validateConflict'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'workspace_id' => 'Пространство',
            'date' => 'Дата',
            'start_time' => 'Начало',
            'end_time' => 'Окончание',
            'notes' => 'Комментарий',
        ];
    }

    public function validateNotPast(string $attribute): void
    {
        if ($this->hasErrors()) {
            return;
        }
        $startAt = $this->getStartAt();
        $today = (new DateTime())->format('Y-m-d');
        if ($this->date < $today) {
            $this->addError($attribute, 'Нельзя бронировать прошедшую дату.');
            return;
        }
        if ($this->date === $today && $startAt < (new DateTime())->format('Y-m-d H:i:s')) {
            $this->addError('start_time', 'Нельзя выбрать прошедшее время.');
        }
    }

    public function validateConflict(): void
    {
        if ($this->hasErrors()) {
            return;
        }
        if (Booking::hasConflict((int) $this->workspace_id, $this->getStartAt(), $this->getEndAt())) {
            $this->addError('workspace_id', 'Выбранное время уже занято. Выберите другой интервал.');
        }
    }

    public function getStartAt(): string
    {
        return $this->date . ' ' . $this->start_time . ':00';
    }

    public function getEndAt(): string
    {
        return $this->date . ' ' . $this->end_time . ':00';
    }

    public function calculatePrice(): float
    {
        $workspace = Workspace::findOne($this->workspace_id);
        if (!$workspace) {
            return 0;
        }
        $tariff = Tariff::findForType($workspace->type);
        if (!$tariff) {
            return 0;
        }
        $start = new DateTime($this->getStartAt());
        $end = new DateTime($this->getEndAt());
        $hours = max(1, ceil(($end->getTimestamp() - $start->getTimestamp()) / 3600));

        return round($hours * (float) $tariff->price_per_hour, 2);
    }

    public function createBooking(int $userId): ?Booking
    {
        if (!$this->validate()) {
            return null;
        }

        $booking = new Booking();
        $booking->user_id = $userId;
        $booking->workspace_id = (int) $this->workspace_id;
        $booking->start_at = $this->getStartAt();
        $booking->end_at = $this->getEndAt();
        $booking->notes = $this->notes;
        $booking->status = Booking::STATUS_CONFIRMED;
        $booking->total_price = $this->calculatePrice();

        if (!$booking->save()) {
            $this->addErrors($booking->getErrors());
            return null;
        }

        $payment = new Payment();
        $payment->booking_id = $booking->id;
        $payment->amount = $booking->total_price;
        $payment->status = Payment::STATUS_PENDING;
        $payment->payment_method = 'online';
        $payment->save(false);

        return $booking;
    }
}
