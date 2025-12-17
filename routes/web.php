<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ClintsController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoomsController;
use App\Http\Controllers\UsersController;
use App\Models\booking;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['middleware'=>['auth']], function () {    
    Route::get('/Home', function () {
        return view('Home');
    })->name('Home');

    
});
Route::resource('user',UsersController::class);
Route::get('login',[LoginController::class, 'login'])->name('login');
Route::post('check',[LoginController::class, 'check'])->name('check');

 Route::resource('C_Rooms',RoomsController::class);
 Route::resource('C_Clints',ClintsController::class);
Route::resource('C_booking',BookingController::class);
