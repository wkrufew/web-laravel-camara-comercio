<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ImportacionController;
use App\Http\Controllers\MapaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Livewire\FormQuestionsManager;
use App\Livewire\QuestionsIndex;
use App\Livewire\UserAssignment;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware([ 'auth:sanctum', config('jetstream.auth_session'), 'verified', ])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])/* ->middleware('can:Ver Dashboard') */->name('dashboard');

    Route::resource('/roles', RoleController::class)->names('roles')->except('show');

    Route::resource('/users', UserController::class)->names('users')->only('index', 'edit', 'update');
    
    Route::resource('/teams', TeamController::class)->names('teams')->only('index', 'create', 'store', 'edit', 'update');

    Route::get('/teams/{team}/assignmentes', UserAssignment::class)->name('user.assignment');
    
    Route::resource('/forms', FormController::class)->names('forms')->only('index', 'show');

    Route::get('/mapa', [MapaController::class, 'index'])->name('mapa');

    Route::get('/questions', QuestionsIndex::class)->name('questions.index');

    Route::get('/form-questions', FormQuestionsManager::class)->name('form-questions');
    
    //ruta para la importacion
    Route::get('/exportacion', [ImportacionController::class, 'index'])->name('exportacion.index');
    //Route::get('/importacion', [ImportacionController::class, 'index'])->name('importacion.index');
    Route::get('/export-surveys', [ImportacionController::class, 'export'])->name('export-surveys');
});

/* RUTAS PARA DESPLEGAR HOSTING COMPARTIDO */
Route::get('key-generate', function () {
    $exitCode = Artisan::call('key:generate');
    return 'Key generada';
});

Route::get('storage-link', function () {
    $exitCode = Artisan::call('storage:link');
    return 'Simbolic Link establecido';
});

Route::get('/optimize-clear', function () {
    $exitCode = Artisan::call('optimize:clear');
    return 'Depurada cache';
});