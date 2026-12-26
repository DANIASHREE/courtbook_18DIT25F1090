<?php

namespace CourtBook\Booking;

class Court
{
    public static function calculateFee(
        array $court,
        int $hours,
        bool $isPeak
    ): float {
        if ($hours < 1) {
            throw new \InvalidArgumentException(
                'Duration must be at least one hour.'
            );
        }

        $rate = $isPeak
            ? $court['peakRate']
            : $court['normalRate'];

        return $rate * $hours;
    }
}