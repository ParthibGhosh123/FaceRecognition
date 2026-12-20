<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentMonthlyPerformance extends Model
{
    use HasFactory;

    protected $table = 'student_monthly_performance';

    protected $fillable = [
        'student_id',
        'month_year',
        'avg_marks',
        'grade',
        'remarks',
    ];

    protected $casts = [
        'avg_marks' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}