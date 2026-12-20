<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminYearlySummary extends Model
{
    protected $table = 'admin_yearly_summary';
    protected $fillable = ['admin_id','year','present_days','absent_days','total_salary'];
    public function admin(){ 
        return $this->belongsTo(Admin::class); 
    }
}