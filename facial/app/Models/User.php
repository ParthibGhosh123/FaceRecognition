<?php

namespace App\Models;

use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasUuids;

    protected $fillable = [
        'uuid',
        'organisation_id',
        'role_id',
        'stream_id',
        'first_name',
        'last_name',
        'email',
        'password',
        'employee_id',
        'status',
        'email_verified_at',
        'last_login_at',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'status'            => UserStatus::class,
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Roles::class);
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function stream(): BelongsTo
    {
        return $this->belongsTo(Stream::class);
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class, 'user_id');
    }

    public function hasRole(string $slug): bool
    {
       
        if (isset($this->attributes['role']) && is_string($this->attributes['role'])) {
            return $this->attributes['role'] === $slug;
        }

        if ($this->relationLoaded('role') && $this->getRelation('role') instanceof Roles) {
            return $this->getRelation('role')->slug === $slug;
        }

        // 3. Nahole relation query diye anchi, property diye na.
        // Property diye anle abar string column ta chole aste pare.
        return $this->role()->first()?->slug === $slug;
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}