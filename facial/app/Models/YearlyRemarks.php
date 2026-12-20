<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class YearlyRemarks extends Model
{
    protected $table = 'yearly_remarks';
    protected $primaryKey = 'y_remark_id';
    public $timestamps = false;
    protected $fillable = ['yearly_id','student_id','remarks','teacher_name'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function yearly(){ return $this->belongsTo(YearlyAttendance::class, 'yearly_id', 'yearly_id'); }
}