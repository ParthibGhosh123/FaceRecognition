<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EarlyDeparture extends Model
{
    protected $fillable = [
        'student_id','user_id','organisation_id','requester_role','date',
        'departure_time','reason','status','approved_by'
    ];

    // Student -> users Table e thake, tai User::class
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}