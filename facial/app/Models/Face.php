<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Face extends Model
{
    protected $fillable = ['student_id','organisation_id','photo','class_status','action'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}