<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthService
{
    /**
     * Create a new class instance.
     */
    public function checkForApi(string $email, string $password): ?Admin
    {
        $admin = Admin::where('email', $email)->first();

        if (! $admin) {
            return null;
        }

        if (! Hash::check($password, $admin->hash_pass)) {
            return null;
        }

        return $admin;
    }
}
