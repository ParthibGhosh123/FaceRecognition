<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminYearlyAttendance extends Model
{
    protected $table = 'admin_yearly_attendances';
    protected $fillable = ['admin_id','year','total_days','working_days','present_days','absent_days','holiday'];
}