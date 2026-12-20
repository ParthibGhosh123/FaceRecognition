<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminAbsentApproval extends Model
{
    protected $table = 'admin_absent_approval';
    protected $fillable = ['application_id','approved_by','status','remarks','approved_at'];
    public function application(){ return $this->belongsTo(AdminAbsentApplication::class,'application_id'); }
    public function approver(){ 
        return $this->belongsTo(Admin::class,'approved_by'); 
    }
}