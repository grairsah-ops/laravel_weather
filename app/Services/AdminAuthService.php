<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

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

    public function logout(Request $request): bool
    {
        if ($request->session()->get('admin') === true) {

            $request->session()->forget('admin');

            return true;
        }

            return false;
    }
}
