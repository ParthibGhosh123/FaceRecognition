<?php

namespace App\Providers;

use App\Models\Leave;
use App\Models\GrantAuthority;
use App\Policies\LeavePolicy;
use App\Policies\GrantPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Leave::class => LeavePolicy::class,
        GrantAuthority::class => GrantPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}