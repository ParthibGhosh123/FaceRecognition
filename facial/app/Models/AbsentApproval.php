<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AbsentApproval extends Model
{
    protected $table = 'absent_approval';
    protected $primaryKey = 'approval_id';
    public $timestamps = false;
    protected $fillable = ['absent_id','student_id','approved_by','status'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function absent(){ return $this->belongsTo(AbsentRecord::class, 'absent_id', 'absent_id'); }
}