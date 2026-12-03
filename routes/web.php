<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaisController;    

Route::get('/consulta-pais', [PaisController::class, 'consultar'])->name('paises.consultar');

Route::get('/', [HomeController::class, 'index']);

Route::get('/inicio', function () {
    return view('inicio');
});

// ==========================================
// 3. CRUD DE ESTUDIANTES PROTEGIDO CON AUTH
// ==========================================
Route::middleware('auth')->group(function () {

    //Listar estudiantes
    Route::get('/estudiantes', [EstudianteController::class, 'index'])->name('estudiantes.index');
    //Mostrar detalle de un estudiante
    Route::get('/estudiantes/{estudiante}', [EstudianteController::class, 'show'])->whereNumber('estudiante')->name('estudiantes.show');
    // Mostrar formulario de registro de un estudiante
    Route::get('/estudiantes/create', [EstudianteController::class, 'create'])->name('estudiantes.create');
    // Guardar un nuevo estudiante
    Route::post('/estudiantes', [EstudianteController::class, 'store'])->name('estudiantes.store');
    // Mostrar formulario de edición
    //Route::get('/estudiantes/{estudiante}/edit', [EstudianteController::class, 'edit'])->name('estudiantes.edit');
    Route::get('/estudiantes/{estudiante}/edit', [EstudianteController::class, 'edit'])
        ->middleware('can:administrar-estudiantes')
        ->name('estudiantes.edit');
    // Actualizar estudiante
    //Route::put('/estudiantes/{estudiante}', [EstudianteController::class, 'update'])->name('estudiantes.update');
    Route::put('/estudiantes/{estudiante}', [EstudianteController::class, 'update'])
        ->middleware('can:administrar-estudiantes')
        ->name('estudiantes.update');
    // Eliminar estudiante
    //Route::delete('/estudiantes/{estudiante}', [EstudianteController::class, 'destroy'])->name('estudiantes.destroy');
    Route::delete('/estudiantes/{estudiante}', [EstudianteController::class, 'destroy'])->middleware('can:administrar-estudiantes')->name('estudiantes.destroy');
});

// ==========================================
// 4. LOGIN Y REGISTRO (SOLO VISITANTES)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return 'Panel exclusivo del administrador';
    })->name('admin');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
