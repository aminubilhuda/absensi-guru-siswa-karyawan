<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\Carbon;

class AttendanceService
{
    /**
     * Validate if current time is within attendance time range
     */
    public function validateAttendanceTime(string $type): array
    {
        $settings = Setting::getAttendanceTimeSettings();
        $now = Carbon::now()->format('H:i');

        if ($type === 'check_in') {
            $start = $settings['check_in_start'];
            $end = $settings['check_in_end'];
            $label = 'check-in';
        } else {
            $start = $settings['check_out_start'];
            $end = $settings['check_out_end'];
            $label = 'check-out';
        }

        $isValid = $now >= $start && $now <= $end;

        return [
            'valid' => $isValid,
            'message' => $isValid 
                ? "Waktu {$label} valid" 
                : "Waktu {$label} hanya tersedia antara {$start} - {$end}",
            'start' => $start,
            'end' => $end,
        ];
    }

    /**
     * Calculate distance between two coordinates using Haversine formula
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meters

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    /**
     * Check if user already has attendance for today
     */
    public function checkDuplicateAttendance(int $userId, string $date): bool
    {
        return \App\Models\Attendance::where('user_id', $userId)
            ->whereDate('date', $date)
            ->exists();
    }

    /**
     * Get attendance time settings
     */
    public function getAttendanceTimeSettings(): array
    {
        return Setting::getAttendanceTimeSettings();
    }
}
