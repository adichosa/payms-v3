<?php

namespace App\Services;

use DateInterval;
use DatePeriod;
use DateTimeImmutable;

class HolidayService
{
    protected $holidayModel;

    public function __construct()
    {
        $this->holidayModel = new \App\Models\HolidayModel();
    }

    public function getHoliday($date)
    {
        return $this->holidayModel->isHoliday($date);
    }

    public function isHoliday($date)
    {
        return $this->getHoliday($date) ? true : false;
    }

    public function getHolidayType($date): ?string
    {
        return $this->getHoliday($date)['type'] ?? null;
    }

    public function isWeekend($date): bool
    {
        return (int) (new DateTimeImmutable($date))->format('N') >= 6;
    }

    public function countWorkingDays($start, $end): int
    {
        $startDate = new DateTimeImmutable($start);
        $endDate = (new DateTimeImmutable($end))->modify('+1 day');
        $holidayDates = array_column($this->holidayModel->getHolidaysInRange($start, $end), 'date');
        $workingDays = 0;

        foreach (new DatePeriod($startDate, new DateInterval('P1D'), $endDate) as $date) {
            $current = $date->format('Y-m-d');
            if (! $this->isWeekend($current) && ! in_array($current, $holidayDates, true)) {
                $workingDays++;
            }
        }

        return $workingDays;
    }
}
