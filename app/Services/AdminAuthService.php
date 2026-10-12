<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function check(string $login, string $email, string $password)
    {
        $admin = DB::table('admins')
            ->where('login', $login)
            ->where('email', $email)
            ->first();

            if (!$admin) {

                return false;
            }
            
        if (!Hash::check($password, $admin->hash_pass)) {

                return false;
        }

                return true;
    }
}
