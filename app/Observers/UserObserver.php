<?php

namespace App\Observers;

use App\Models\User;
use App\Services\PermissionService;

class UserObserver
{
    public function updated(User $user)
    {
        PermissionService::forget($user);
    }
}
