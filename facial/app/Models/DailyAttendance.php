<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DailyAttendance extends Model
{
    protected $table = 'daily_attendance';
    protected $primaryKey = 'daily_id';
    public $timestamps = false;
    protected $fillable = ['student_id','monthly_id','date','status'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function monthly(){ return $this->belongsTo(MonthlyAttendance::class, 'monthly_id', 'monthly_id'); }
}