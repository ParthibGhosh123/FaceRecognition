<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AdminMonthlySalary extends Model
{
    protected $table = 'admin_monthly_salary';
    protected $fillable = ['admin_id','month_year','base_salary','bonus','deduction','net_salary'];
    public function admin(){ return $this->belongsTo(Admin::class); }
}