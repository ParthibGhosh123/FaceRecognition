<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MonthlySubjectWise extends Model
{
    protected $table = 'monthly_subject_wise';
    protected $primaryKey = 'ms_id';
    public $timestamps = false;
    protected $fillable = ['student_id','monthly_id','subject_name','present_days','total_days'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function monthly(){ return $this->belongsTo(MonthlyAttendance::class, 'monthly_id', 'monthly_id'); }
}