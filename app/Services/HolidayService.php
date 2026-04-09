<?php

namespace App\Services;

class HolidayService
{
    protected $holidayModel;

    public function __construct()
    {
        $this->holidayModel = new \App\Models\HolidayModel();
    }

    public function getHoliday($date)
    {
        return $this->holidayModel
            ->where('date', $date)
            ->first();
    }

    public function isHoliday($date)
    {
        return $this->getHoliday($date) ? true : false;
    }
}