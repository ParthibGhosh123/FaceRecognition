<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class YearlyAttendance extends Model
{
    protected $table = 'yearly_attendance';
    protected $primaryKey = 'yearly_id';
    public $timestamps = false;
    protected $fillable = ['student_id','year','total_working_days','total_present_days','total_absent_days'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
}