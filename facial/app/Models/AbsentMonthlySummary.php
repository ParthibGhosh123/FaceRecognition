<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AbsentMonthlySummary extends Model
{
    protected $table = 'absent_monthly_summary';
    protected $primaryKey = 'abs_sum_id';
    public $timestamps = false;
    protected $fillable = ['student_id','month','year','total_absent_days'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
}