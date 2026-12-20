<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MonthlyLeave extends Model
{
    protected $table = 'monthly_leave';
    protected $primaryKey = 'leave_id';
    public $timestamps = false;
    protected $fillable = ['student_id','monthly_id','from_date','to_date','reason','status'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function monthly(){ return $this->belongsTo(MonthlyAttendance::class, 'monthly_id', 'monthly_id'); }
}