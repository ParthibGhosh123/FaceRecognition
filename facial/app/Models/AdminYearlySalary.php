<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminYearlySalary extends Model
{
    protected $table = 'admin_yearly_salary';
    protected $fillable = ['admin_id','year','total_salary','total_bonus','total_deduction'];
    public function admin(){ 
        return $this->belongsTo(Admin::class); 
    }
}