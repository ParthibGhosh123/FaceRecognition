<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminYearlyLeave extends Model
{
    protected $table = 'admin_yearly_leave';
    protected $fillable = ['admin_id','year','total_leave','casual_leave','sick_leave'];
    public function admin(){ 
        return $this->belongsTo(Admin::class); 
    }
}