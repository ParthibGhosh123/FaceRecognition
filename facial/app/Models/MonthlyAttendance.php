<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MonthlyAttendance extends Model
{
    protected $table = 'monthly_attendance';
    protected $primaryKey = 'monthly_id';
    public $timestamps = false;
    protected $fillable = ['student_id','month','year','total_working_days','total_present_days','total_absent_days'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
}