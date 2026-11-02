<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;

class AdminController extends Controller
{
    public function index()
    {
        $cities = City::all();
        return view('admin.index', [
            'cities' => $cities
        ]);
        
    }
}
