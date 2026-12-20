<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminAbsentReason extends Model
{
    protected $table = 'admin_absent_reason';
    protected $fillable = ['reason_name','description'];
}