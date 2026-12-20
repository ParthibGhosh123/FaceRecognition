<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AbsentReason extends Model
{
    protected $table = 'absent_reason';
    protected $primaryKey = 'reason_id';
    public $timestamps = false;
    protected $fillable = ['absent_id','student_id','reason'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function absent(){ return $this->belongsTo(AbsentRecord::class, 'absent_id', 'absent_id'); }
}