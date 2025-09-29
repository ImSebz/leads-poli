<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [LeadController::class, 'index'])->name('lead.form');
Route::post('/lead', [LeadController::class, 'store'])->name('lead.store');

// Endpoints para catálogos dinámicos
Route::get('/api/ciudades', [LeadController::class, 'getCities'])->name('lead.ciudades');
Route::get('/api/modalidades', [LeadController::class, 'getModalities'])->name('lead.modalidades');

// Endpoints adicionales para catálogos (opcionales para uso futuro)
Route::get('/api/departamentos', [LeadController::class, 'getStates'])->name('lead.departamentos');
Route::get('/api/tipos-programa', [LeadController::class, 'getProgramTypes'])->name('lead.tipos-programa');
Route::get('/api/sedes', [LeadController::class, 'getCampuses'])->name('lead.sedes');
Route::get('/api/programas', [LeadController::class, 'getPrograms'])->name('lead.programas');
Route::get('/api/tipos-documento', [LeadController::class, 'getDocumentTypes'])->name('lead.tipos-documento');

// Endpoint de prueba para verificar conectividad
Route::get('/api/test-endpoints', [LeadController::class, 'testEndpoints'])->name('lead.test-endpoints');
