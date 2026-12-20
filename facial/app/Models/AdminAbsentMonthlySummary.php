<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminAbsentMonthlySummary extends Model
{
    protected $table = 'admin_absent_monthly_summary';
    protected $fillable = ['admin_id','month_year','total_absent','total_approved','total_pending'];
    public function admin(){ 
        return $this->belongsTo(Admin::class); 
    }
}