<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AbsentApplication extends Model
{
    protected $table = 'absent_application';
    protected $primaryKey = 'app_id';
    public $timestamps = false;
    protected $fillable = ['absent_id','student_id','from_date','to_date','document_path'];
    public function student(){ return $this->belongsTo(Student::class, 'student_id', 'id'); }
    public function absent(){ return $this->belongsTo(AbsentRecord::class, 'absent_id', 'absent_id'); }
}