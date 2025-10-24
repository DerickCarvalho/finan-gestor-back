<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix'=>'usuarios'], function() {
    Route::post('/criar', [UsuarioController::class, 'store']);
    Route::get('/', [UsuarioController::class, 'index']);
    Route::get('/{id}', [UsuarioController::class, 'show']);
    Route::put('/editar/{id}', [UsuarioController::class, 'update']);
    Route::put('/desativar/{id}', [UsuarioController::class, 'deactivate']);
    Route::put('/ativar/{id}', [UsuarioController::class, 'activate']);
});