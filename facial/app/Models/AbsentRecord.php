<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AbsentRecord extends Model
{
    protected $table = 'absent_records';
    protected $primaryKey = 'absent_id';
    public $timestamps = false;
    protected $fillable = ['student_id','date','subject_name'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
}