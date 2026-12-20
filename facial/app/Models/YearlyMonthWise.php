<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class YearlyMonthWise extends Model
{
    protected $table = 'yearly_month_wise';
    protected $primaryKey = 'ym_id';
    public $timestamps = false;
    protected $fillable = ['yearly_id','student_id','month','present_days'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function yearly(){ return $this->belongsTo(YearlyAttendance::class, 'yearly_id', 'yearly_id'); }
}