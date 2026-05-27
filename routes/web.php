<?php

use App\Models\Empleado;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/empleados', function () {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
    })->name('empleados.index');
});
Route::get('/login-sigah', function () {
    return view('auth.login-sigah');
});
