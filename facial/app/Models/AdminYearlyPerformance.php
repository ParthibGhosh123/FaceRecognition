<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminYearlyPerformance extends Model
{
    protected $table = 'admin_yearly_performance';
    protected $fillable = ['admin_id','year','avg_rating','remarks'];
    public function admin(){ 
        return $this->belongsTo(Admin::class); 
    }
}