<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AdminAuthService;

class AdminAuthController extends Controller
{
    private AdminAuthService $adminAuthService;

    public function __construct(AdminAuthService $adminAuthService)
    {
        $this->adminAuthService = $adminAuthService;
    }


    public function form()
    {
        return view('admin_auth_form');
    }

    public function login(Request $request)
    {
        $login = $request->input('login');
        $email = $request->input('email');
        $password = $request->input('password');
        
        $answer = $this->adminAuthService->check($login, $email, $password);

        if ($answer) {
            $request->session()->regenerate();

            $request->session()->put('admin', true);

            return redirect('/admin');
        }

        return response('Unauthorized', 401);

    }

    public function logout(Request $request)
    {
        $this->adminAuthService->logout($request);
        

            return redirect('/');
    }
}
