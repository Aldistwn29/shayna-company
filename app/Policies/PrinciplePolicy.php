<?php

namespace App\Policies;

use App\Models\Principle;
use App\Models\User;

class PrinciplePolicy
{
    /**
     * Izinkan akses hanya untuk user terautentikasi.
     */
    public function before(?User $user): bool|null
    {
        return $user ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Principle $principle): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Principle $principle): bool
    {
        return true;
    }

    public function delete(User $user, Principle $principle): bool
    {
        return true;
    }
}

