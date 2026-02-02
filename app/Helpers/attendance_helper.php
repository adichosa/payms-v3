<?php

if (! function_exists('timeDiffHours')) {
    function timeDiffHours(string $start, string $end): float
    {
        return round((strtotime($end) - strtotime($start)) / 3600, 2);
    }
}

if (! function_exists('computeLateHours')) {
    function computeLateHours(
        string $actualIn,
        string $scheduledIn = '08:00',
        int $graceMinutes = 5
    ): float {
        $scheduledTime = strtotime($scheduledIn);
        $graceSeconds  = $graceMinutes * 60;
        $actualTime    = strtotime($actualIn);

        $lateSeconds = max(0, $actualTime - ($scheduledTime + $graceSeconds));

        return round($lateSeconds / 3600, 2);
    }
}

if (! function_exists('computeSessionUndertimeHours')) {
    function computeSessionUndertimeHours(
        string $actualOut,
        string $scheduledOut
    ): float {
        $scheduledTime = strtotime($scheduledOut);
        $actualTime    = strtotime($actualOut);

        // Undertime only if actual out is earlier than scheduled out
        $undertimeSeconds = max(0, $scheduledTime - $actualTime);

        return round($undertimeSeconds / 3600, 2);
    }
}

if (! function_exists('computeTotalUndertimeHours')) {
    function computeTotalUndertimeHours(
        array $dtr,
        array $schedule = [
            'am_out' => '12:00',
            'pm_out' => '17:00',
        ]
    ): float {
        $amUndertime=0;
        $pmUndertime=0;

         
        if (!empty($dtr['am_out'])){
            $amUndertime = computeSessionUndertimeHours(
                $dtr['am_out'],
                $schedule['am_out']
            );}
        
        if (!empty($dtr['pm_out'])){
            $pmUndertime = computeSessionUndertimeHours(
                $dtr['pm_out'],
                $schedule['pm_out']
            );}

        return round($amUndertime + $pmUndertime, 2);
    }
}

if (!function_exists('computeHourlyRate')) {
    function computeHourlyRate($monthlySalary)
    {
        //Some companies uses 22, others 21.67
        $workingDaysPerMonth = 22; // Mon–Fri standard
        $hoursPerDay = 8;

        $dailyRate = $monthlySalary / $workingDaysPerMonth;
        $hourlyRate = $dailyRate / $hoursPerDay;

        return round($hourlyRate, 2);
    }
}