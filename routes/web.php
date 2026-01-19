<?php

use App\Http\Controllers\DashBoard;
use App\Models\Users;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });
Route::get('/', [DashBoard::class, 'index']);

// Route::get('/', [Users::class, 'profiles']);