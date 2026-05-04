<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/{any}', function () {
    return view('layouts.app'); 
})->where('any', '.*');
