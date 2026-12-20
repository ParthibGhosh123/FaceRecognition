<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminAbsentApplication extends Model
{
    protected $table = 'admin_absent_application';
    protected $fillable = ['admin_id','reason_id','absent_date','end_date','status','reason_text'];
    public function admin(){ return $this->belongsTo(Admin::class); }
    public function reason(){ return $this->belongsTo(AdminAbsentReason::class,'reason_id'); }
    public function approval(){ 
        return $this->hasOne(AdminAbsentApproval::class,'application_id'); 
    }
}