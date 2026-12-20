<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GrantAuthority extends Model
{
    protected $fillable = [
        'organisation_id', 'user_id', 'authority_type',
        'description', 'granted_by', 'status'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function grantedBy() {
        return $this->belongsTo(User::class, 'granted_by');
    }
}