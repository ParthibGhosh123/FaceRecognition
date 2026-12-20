<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminMonthlyAttendance extends Model
{
    public $timestamps = false; 

    protected $table = 'admin_monthly_attendance';

    protected $fillable = [
        'admin_id',
        'month_year',
        'total_days',
        'present_days',
        'absent_days',
    ];
}