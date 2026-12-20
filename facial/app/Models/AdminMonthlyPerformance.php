<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AdminMonthlyPerformance extends Model
{
    protected $table = 'admin_monthly_performance';
    protected $fillable = ['admin_id','month_year','rating','remarks'];
    public function admin(){ 
        return $this->belongsTo(Admin::class); 
    }
}