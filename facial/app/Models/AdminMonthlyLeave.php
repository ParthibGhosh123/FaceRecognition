<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AdminMonthlyLeave extends Model
{
    protected $table = 'admin_monthly_leave';
    protected $fillable = ['admin_id','month_year','casual_leave','sick_leave','total_leave'];
    public function admin()
    { 
        return $this->belongsTo(Admin::class);
    }
}