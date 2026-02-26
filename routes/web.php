<?php

use Illuminate\Support\Facades\Route;

 Route::get('/', function () {
    return view('welcome');
});

/* Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
}); */



Route::group(['middleware' => 'auth', 'verified'], function () {
    Route::get('admin/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    /*  */
    /* Route::get('admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard'); */

    /* Route::get('admin/dashboard', DashboardController::class)->name('admin.dashboard');
    Route::get('admin/users', ListUsers::class)->name('admin.users'); */
});
