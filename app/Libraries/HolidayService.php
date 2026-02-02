<?php
namespace App\Libraries;

use App\Models\HolidayModel;
use DateTime;
use DateInterval;
use DatePeriod;

class HolidayService
{
    protected $holidayModel;

    public function __construct()
    {
        $this->holidayModel = new HolidayModel();
    }

    public function isHoliday($date)
    {
        return $this->holidayModel->isHoliday($date);
    }

    public function isWeekend($date)
    {
        $day = date('N', strtotime($date)); // 6 = Sat, 7 = Sun
        return ($day >= 6);
    }

    public function countWorkingDays($start, $end)
    {
        $startDate = new DateTime($start);
        $endDate   = new DateTime($end);
        $endDate->modify('+1 day');

        $holidays = $this->holidayModel->getHolidaysInRange($start, $end);
        $holidayDates = array_column($holidays, 'holiday_date');

        $period = new DatePeriod($startDate, new DateInterval('P1D'), $endDate);

        $workingDays = 0;

        foreach ($period as $date) {
            $current = $date->format('Y-m-d');

            if ($this->isWeekend($current)) continue;
            if (in_array($current, $holidayDates)) continue;

            $workingDays++;
        }

        return $workingDays;
    }

    public function getHolidayType($date)
    {
        $holiday = $this->holidayModel->isHoliday($date);
        return $holiday ? $holiday['type'] : null;
    }
}
