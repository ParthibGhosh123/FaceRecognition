<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class YearlySubjectWise extends Model
{
    protected $table = 'yearly_subject_wise';
    protected $primaryKey = 'ys_id';
    public $timestamps = false;
    protected $fillable = ['yearly_id','student_id','subject_name','present_days','total_days'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function yearly(){ return $this->belongsTo(YearlyAttendance::class, 'yearly_id', 'yearly_id'); }
}