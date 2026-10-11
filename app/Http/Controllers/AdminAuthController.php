<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function form()
    {
        return view('admin_auth_form');
    }
}
