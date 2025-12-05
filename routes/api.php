<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\API_UsuarioController;
use App\Http\Controllers\Api\API_HorarioController;
use App\Http\Controllers\Api\API_MateriaController;
use App\Http\Controllers\Api\API_AuthController;
use App\Http\Controllers\API\API_OcupacionController;
use App\Http\Controllers\API\API_ReservaController;


Route::get('/ocupacion/{usuario_id}', [API_OcupacionController::class, 'obtenerOcupacion']);
Route::post('/auth/login',[API_AuthController::class, 'iniciar']);
Route::post('/auth/logout', [API_AuthController::class, 'cerrar'])->middleware('auth:sanctum');

Route::post('/usuarios',[API_UsuarioController::class, 'guardar']);
Route::get('/usuarios',[API_UsuarioController::class, 'listar']);
Route::get('/usuarios/{id}',[API_UsuarioController::class, 'ver']);
Route::patch('/usuarios/{id}',[API_UsuarioController::class, 'actualizar']);
Route::patch('/usuarios/cambiar-contrasena', [API_UsuarioController::class, 'cambiarContrasena'])->middleware('auth:sanctum');
Route::delete('/usuarios/{id}', [API_UsuarioController::class, 'eliminar']);

Route::post('/horarios',[API_HorarioController::class, 'guardar']);
Route::get('/horarios',[API_HorarioController::class, 'listar']);
Route::get('/horarios/{id}',[API_HorarioController::class, 'ver']);
Route::patch('/horarios/{id}',[API_HorarioController::class, 'actualizar']);
Route::delete('/horarios/{id}', [API_HorarioController::class, 'eliminar']);

Route::post('/materias',[API_MateriaController::class, 'guardar']);
Route::get('/materias',[API_MateriaController::class, 'listar']);
Route::get('/materias/{id}',[API_MateriaController::class, 'ver']);
Route::patch('/materias/{id}',[API_MateriaController::class, 'actualizar']);
Route::delete('/materias/{id}', [API_MateriaController::class, 'eliminar']);

Route::post('/reservas',[API_ReservaController::class, 'guardar']);