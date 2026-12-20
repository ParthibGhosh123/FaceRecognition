<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class YearlyResult extends Model
{
    protected $table = 'yearly_result';
    protected $primaryKey = 'result_id';
    public $timestamps = false;
    protected $fillable = ['yearly_id','student_id','total_percent','grade','promotion_status'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function yearly(){ return $this->belongsTo(YearlyAttendance::class, 'yearly_id', 'yearly_id'); }
}