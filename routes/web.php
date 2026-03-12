<?php

use App\Http\Controllers\Admin\FuncionarioController;
use App\Http\Controllers\Admin\PlantillaController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\CalendarController;

Route::redirect('/', '/admin');

/*  Route::get('/', function () {
    return view('welcome');
}); */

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
    /*  Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard'); */

    Route::get('/admin', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('admin/roles', [RoleController::class, 'index'])->name('admin.roles.index');
    Route::get('admin/roles/{role}/edit', [RoleController::class, 'edit'])->name('admin.roles.edit');
    Route::get('admin/roles/create', [RoleController::class, 'create'])->name('admin.roles.create');
    Route::post('admin/roles/store', [RoleController::class, 'store'])->name('admin.roles.store');
    Route::put('admin/roles/update/{role}', [RoleController::class, 'update'])->name('admin.roles.update');
    Route::delete('admin/roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy');

    Route::get('admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::get('admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('admin/users/store', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('admin/users/update/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('admin/plantillas', [PlantillaController::class, 'index'])->name('admin.plantillas.index');
    Route::get('admin/plantillas/{plantilla}/edit', [PlantillaController::class, 'edit'])->name('admin.plantillas.edit');
    Route::get('admin/plantillas/create', [PlantillaController::class, 'create'])->name('admin.plantillas.create');
    Route::post('admin/plantillas/store', [PlantillaController::class, 'store'])->name('admin.plantillas.store');
    Route::put('admin/plantillas/update/{plantilla}', [PlantillaController::class, 'update'])->name('admin.plantillas.update');
    Route::delete('admin/plantillas/{plantilla}', [PlantillaController::class, 'destroy'])->name('admin.plantillas.destroy');

    Route::get('admin/funcionarios', [FuncionarioController::class, 'index'])->name('admin.funcionarios.index');
    Route::get('admin/funcionarios/{funcionario}/edit', [FuncionarioController::class, 'edit'])->name('admin.funcionarios.edit');
    Route::get('admin/funcionarios/create', [FuncionarioController::class, 'create'])->name('admin.funcionarios.create');
    Route::post('admin/funcionarios/store', [FuncionarioController::class, 'store'])->name('admin.funcionarios.store');
    Route::put('admin/funcionarios/update/{funcionario}', [FuncionarioController::class, 'update'])->name('admin.funcionarios.update');
    Route::delete('admin/funcionarios/{funcionario}', [FuncionarioController::class, 'destroy'])->name('admin.funcionarios.destroy');

    Route::get('admin/funcionarios/{funcionario}/schedules', [FuncionarioController::class, 'schedules'])->name('admin.funcionarios.schedules');

    Route::get('admin/appointments/{appointment}/consultation', [AppointmentController::class, 'consultation'])
        ->name('admin.appointments.consultation');

    Route::get('admin/appointments', [AppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('admin/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('admin.appointments.edit');
    Route::get('admin/appointments/create', [AppointmentController::class, 'create'])->name('admin.appointments.create');
    Route::post('admin/appointments/store', [AppointmentController::class, 'store'])->name('admin.appointments.store');
    Route::put('admin/appointments/update/{appointment}', [AppointmentController::class, 'update'])->name('admin.appointments.update');
    Route::delete('admin/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('admin.appointments.destroy');
    Route::get('admin/appointments/{appointment}', [AppointmentController::class, 'show'])->name('admin.appointments.show');

    Route::get('admin/calendar', [CalendarController::class, 'index'])->name('admin.calendar.index');

    /*  */
    /* Route::get('admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard'); */

    /* Route::get('admin/dashboard', DashboardController::class)->name('admin.dashboard');
    Route::get('admin/users', ListUsers::class)->name('admin.users'); */
});
