<?php

namespace app\models;

use DateInterval;
use DatePeriod;
use DateTime;

class BookingSlotHelper
{
    public static function getFreeSlots(int $workspaceId, string $date, string $dayStart, string $dayEnd): array
    {
        $slots = [];
        $start = new DateTime($date . ' ' . $dayStart);
        $end = new DateTime($date . ' ' . $dayEnd);
        $period = new DatePeriod($start, new DateInterval('PT1H'), $end);

        foreach ($period as $slotStart) {
            $slotEnd = (clone $slotStart)->modify('+1 hour');
            $from = $slotStart->format('Y-m-d H:i:s');
            $to = $slotEnd->format('Y-m-d H:i:s');

            if ($date === date('Y-m-d') && $slotStart < new DateTime()) {
                continue;
            }

            if (!Booking::hasConflict($workspaceId, $from, $to)) {
                $slots[] = [
                    'start' => $slotStart->format('H:i'),
                    'end' => $slotEnd->format('H:i'),
                    'label' => $slotStart->format('H:i') . ' - ' . $slotEnd->format('H:i'),
                ];
            }
        }

        return $slots;
    }
}
