<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;

class DashBoard extends Controller
{
    public function index()
    {
        return view('index');
    }
    // public function profiles()
    // {

    //     $profiles = Users::all();

    //     return response()->json($profiles);
    // }
}
