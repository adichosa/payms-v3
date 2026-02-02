<?php 

namespace App\Models;
use CodeIgniter\Model;

class HolidayModel extends Model
{
    protected $table = 'holidays';
    protected $allowedFields = ['holiday_date','name','type','is_recurring','created_at','updated_at'];
    protected $useTimestamps = true;

    public function getHolidaysInRange($start, $end)
    {
        return $this->where('holiday_date >=', $start)
                    ->where('holiday_date <=', $end)
                    ->findAll();
    }

    public function isHoliday($date)
    {
        return $this->where('holiday_date', $date)->first();
    }
}
