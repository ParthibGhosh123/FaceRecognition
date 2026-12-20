<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MonthlySummary extends Model
{
    protected $table = 'monthly_summary';
    protected $primaryKey = 'summary_id';
    public $timestamps = false;
    protected $fillable = ['student_id','monthly_id','attendance_percent','remarks','teacher_name'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function monthly(){ return $this->belongsTo(MonthlyAttendance::class, 'monthly_id', 'monthly_id'); }
}