<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminAbsentRecords extends Model
{
    protected $table = 'admin_absent_records';
    protected $fillable = ['admin_id','application_id','reason_id','absent_date','status'];
    public function admin(){ return $this->belongsTo(Admin::class); }
    public function application(){ return $this->belongsTo(AdminAbsentApplication::class,'application_id'); }
    public function reason(){ 
        return $this->belongsTo(AdminAbsentReason::class,'reason_id'); 
    }
}