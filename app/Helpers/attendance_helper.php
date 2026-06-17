<?php

if (! function_exists('timeDiffHours')) {
    function timeDiffHours($start, $end): float
    {
        return round((strtotime($end) - strtotime($start)) / 3600, 2);
        
    }
}

if (! function_exists('timeDiffMinutes')) {
    function timeDiffMinutes($start, $end): int
    {
        return (int) floor((strtotime($end) - strtotime($start)) / 60);
    }
}

if (! function_exists('sanitizeLogs')) {
    function sanitizeLogs($data, $grace_period, $w)
    {
        $w_temp=[
            'am_in' => (int) date('H', strtotime($w['in_am'])),
            'am_out' => (int) date('H', strtotime($w['out_am'])),
            'pm_in' => (int) date('H', strtotime($w['in_pm'])),
            'pm_out' => (int) date('H', strtotime($w['out_pm']))
        ];

        $temp_am_in = (int) date('H', strtotime($data['am_in']));
        $temp_am_in_min = (int) date('i', strtotime($data['am_in']));
        $temp_am_out = (int) date('H', strtotime($data['am_out']));            
        $temp_am_out_min = (int) date('i', strtotime($data['am_out']));
        $temp_pm_in = (int) date('H', strtotime($data['pm_in']));
        $temp_pm_in_min = (int) date('i', strtotime($data['pm_in']));
        $temp_pm_out = (int) date('H', strtotime($data['pm_out']));
        $temp_pm_out_min = (int) date('i', strtotime($data['pm_out']));

        $am_in = $data['am_in'];
        $am_out = $data['am_out'];
        $pm_in = $data['pm_in'];
        $pm_out = $data['pm_out'];
        
        if ($temp_am_in < $w_temp['am_in'] || ($temp_am_in==$w_temp['am_in'] && $temp_am_in_min <= $grace_period)) $am_in = $w['in_am'];
        if ($temp_am_out >= $w_temp['am_out'] && $temp_am_out_min>=1) $am_out = $w['out_am'];
        if ($temp_pm_in < $w_temp['pm_in'] || ($temp_pm_in==$w_temp['pm_in'] && $temp_pm_in_min <= $grace_period)) $pm_in = $w['in_pm'];
        if ($temp_pm_out >= $w_temp['pm_out'] && $temp_pm_out_min>=1) $pm_out = $w['out_pm'];

        return [
            'am_in' => $am_in,
            'am_out' => $am_out,
            'pm_in' => $pm_in,
            'pm_out' => $pm_out
        ];        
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

if (! function_exists('computeLateMinutes')) {
    function computeLateMinutes(
        string $actualIn,
        string $scheduledIn = '08:00',
        int $graceMinutes = 5
    ): int {
        $scheduledTime = strtotime($scheduledIn);
        $graceSeconds  = $graceMinutes * 60;
        $actualTime    = strtotime($actualIn);

        $lateSeconds = max(0, $actualTime - ($scheduledTime + $graceSeconds));
        $lateMinutes = $lateSeconds / 60;
        if ($lateMinutes > 0) $lateMinutes=$lateMinutes+10;


        return (int) round($lateMinutes);
    }
}

if (! function_exists('getWorkingHours')) {
    function getWorkingHours(DateTime $start, DateTime $end): float
    {
        $totalHours = 0;

        $current = clone $start;

        while ($current < $end) {

            $date = $current->format('Y-m-d');

            // Morning shift
            $morningStart = new DateTime($date . ' 08:00:00');
            $morningEnd   = new DateTime($date . ' 12:00:00');

            // Afternoon shift
            $afternoonStart = new DateTime($date . ' 13:00:00');
            $afternoonEnd   = new DateTime($date . ' 17:00:00');

            // Calculate overlap with morning shift
            $s = max($current->getTimestamp(), $morningStart->getTimestamp());
            $e = min($end->getTimestamp(), $morningEnd->getTimestamp());

            if ($s < $e) {
                $totalHours += ($e - $s) / 3600;
            }

            // Calculate overlap with afternoon shift
            $s = max($current->getTimestamp(), $afternoonStart->getTimestamp());
            $e = min($end->getTimestamp(), $afternoonEnd->getTimestamp());

            if ($s < $e) {
                $totalHours += ($e - $s) / 3600;
            }

            // Move to next day
            $current->setTime(0, 0, 0);
            $current->modify('+1 day');
        }

        return round($totalHours, 2);
    }
}

if (! function_exists('computeSessionUndertimeMinutes')) {
    function computeSessionUndertimeMinutes(
        string $actualOut,
        string $scheduledOut
    ): float {
        $scheduledTime = strtotime($scheduledOut);
        $actualTime    = strtotime($actualOut);

        // Undertime only if actual out is earlier than scheduled out
        $undertimeSeconds = max(0, $scheduledTime - $actualTime);

        return round($undertimeSeconds / 60, 2);
       
    }
}

if (! function_exists('computeTotalUndertimeMinutes')) {
    function computeTotalUndertimeMinutes(
        array $dtr,
        array $schedule = [
            'am_out' => '12:00',
            'pm_out' => '17:00',
        ]
    ): float {
        $amUndertime=0;
        $pmUndertime=0;
         
        if (!empty($dtr['am_out'])){
            $amUndertime = computeSessionUndertimeMinutes(
                $dtr['am_out'],
                $schedule['am_out']
            );}
        
        if (!empty($dtr['pm_out'])){
            $pmUndertime = computeSessionUndertimeMinutes(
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





// if (!function_exists('getLeavesForPayroll')) {
//     function getLeavesForPayroll($employeeId, $startPeriod, $endPeriod)
//     {
//         return $this->db->table('leave_requests')
//             ->where('employee_id', $employeeId)
//             ->where('status', 'approved')
//             ->where('start_date <=', $endPeriod)
//             ->where('end_date >=', $startPeriod)
//             ->get()
//             ->getResult();
//     }
// }

// if (!function_exists('computeLeaveDaysInPeriod')) {
//     function computeLeaveDaysInPeriod($leave, $startPeriod, $endPeriod)
//     {
//         $leaveStart = new \DateTime($leave->start_date);
//         $leaveEnd   = new \DateTime($leave->end_date);

//         $periodStart = new \DateTime($startPeriod);
//         $periodEnd   = new \DateTime($endPeriod);

//         // get overlap
//         $actualStart = $leaveStart > $periodStart ? $leaveStart : $periodStart;
//         $actualEnd   = $leaveEnd < $periodEnd ? $leaveEnd : $periodEnd;

//         return $actualStart->diff($actualEnd)->days + 1;
//     }
// }