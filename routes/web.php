<?php
use App\Http\Controllers\EncuestaController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TareaController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\MemoriaController;
use App\Http\Controllers\CronometroController;
use App\Http\Controllers\PropinaController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('tareas', TareaController::class);
Route::resource('notas', NotaController::class);
Route::resource('gastos', GastoController::class);
Route::resource('reservas', ReservaController::class);
Route::resource('eventos', EventoController::class);
Route::resource('recetas', RecetaController::class);
Route::resource('encuestas', EncuestaController::class);
Route::resource('password', PasswordController::class);
Route::resource('memoria', MemoriaController::class);
Route::resource('cronometro', CronometroController::class);
Route::resource('propinas', PropinaController::class);
Route::get('/propinas', [PropinaController::class, 'index']);