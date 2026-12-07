<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\InstitucionController;
use App\Http\Controllers\EjeController;
use App\Http\Controllers\ObjetivoNacionalController;
use App\Http\Controllers\MetaPndController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\SubsectorController;
use App\Http\Controllers\OdsController;
use App\Http\Controllers\ObservacionController;
use App\Http\Controllers\UsuarioExternoController;

/*
|--------------------------------------------------------------------------
| RUTA PRINCIPAL (HOME)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('dashboard');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD PROTEGIDO
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    

    // CRUDS DEL SISTEMA SIPeIP
    Route::resource('observaciones', ObservacionController::class);
    Route::resource('roles', RoleController::class);
    Route::get('roles/{id}/permisos', [RoleController::class, 'permisos'])
    ->name('roles.permisos');
    Route::resource('users', UserController::class);
    Route::resource('plans', PlanController::class);
    Route::resource('institucions', InstitucionController::class);
    Route::resource('ejes', EjeController::class);
    Route::resource('objetivo_nacionales', ObjetivoNacionalController::class);  
    Route::resource('meta_pnds', MetaPndController::class);
    Route::resource('proyectos', ProyectoController::class);
    Route::resource('subsectores', SubsectorController::class);
    Route::resource('ods', OdsController::class);
    Route::resource('usuario_externos', UsuarioExternoController::class);

Route::get('/dashboard/usuario-externo', function () {
    return view('usuario_externo.dashboard');
})->middleware(['auth'])->name('dashboard.externo');

});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';