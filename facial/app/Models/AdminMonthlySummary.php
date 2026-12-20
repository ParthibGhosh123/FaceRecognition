<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AdminMonthlySummary extends Model
{
    protected $table = 'admin_monthly_summary';
    protected $fillable = ['admin_id','month_year','present_days','absent_days','total_salary'];
    public function admin(){ 
        return $this->belongsTo(Admin::class); 
    }
}