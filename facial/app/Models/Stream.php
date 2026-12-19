<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Stream extends Model
{   
    use HasUuids;
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;   // streams has no created_at/updated_at
    
    protected $fillable = ['code', 'name', 'organisation_id', 'status'];
        public function uniqueIds(): array
    {
        return ['uuid'];
    }
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'stream_id', 'code');
    }

    public function routines(): HasMany
    {
        return $this->hasMany(Routine::class, 'stream_id', 'code');
    }
     public function students(): HasMany
    {
        return $this->hasMany(User::class, 'stream_id', 'code');
    }
        public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }
}