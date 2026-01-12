<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\API_UsuarioController;
use App\Http\Controllers\Api\API_HorarioController;
use App\Http\Controllers\Api\API_MateriaController;
use App\Http\Controllers\Api\API_AulaController;
use App\Http\Controllers\Api\API_GrupoController;
use App\Http\Controllers\Api\API_AuthController;
use App\Http\Controllers\Api\API_OcupacionController;
use App\Http\Controllers\Api\API_ReservaController;
use App\Http\Controllers\Api\API_TipoReservaController;


// 🔐 Autenticación
Route::post('/auth/login', [API_AuthController::class, 'iniciar']);
Route::post('/auth/logout', [API_AuthController::class, 'cerrar'])->middleware('auth:sanctum');


// 📊 Ocupación
Route::post('/ocupacion', [API_OcupacionController::class, 'obtenerOcupacion']);


// 👤 Usuarios
Route::post('/usuarios', [API_UsuarioController::class, 'guardar']);
Route::get('/usuarios', [API_UsuarioController::class, 'listar']);
Route::get('/maestro/listarMaestros', [API_UsuarioController::class, 'listarMaestros']); 
Route::patch('/usuarios/{id}/cambiar-contrasena', [API_UsuarioController::class, 'cambiarContrasena']);
Route::get('/usuarios/{id}', [API_UsuarioController::class, 'ver']);
Route::patch('/usuarios/{id}', [API_UsuarioController::class, 'actualizar']);
Route::delete('/usuarios/{id}', [API_UsuarioController::class, 'eliminar']);


// ⏰ Horarios
Route::post('/horarios', [API_HorarioController::class, 'guardar']);
Route::get('/horarios', [API_HorarioController::class, 'listar']);
Route::get('/horarios/{id}', [API_HorarioController::class, 'ver']);
Route::patch('/horarios/{id}', [API_HorarioController::class, 'actualizar']);
Route::delete('/horarios/{id}', [API_HorarioController::class, 'eliminar']);


// 📘 Materias
Route::post('/materias', [API_MateriaController::class, 'guardar']);
Route::get('/materias', [API_MateriaController::class, 'listar']);
Route::get('/materias/{id}', [API_MateriaController::class, 'ver']);
Route::patch('/materias/{id}', [API_MateriaController::class, 'actualizar']);
Route::delete('/materias/{id}', [API_MateriaController::class, 'eliminar']);


// 🏫 Aulas
Route::post('/aulas', [API_AulaController::class, 'guardar']);
Route::get('/aulas', [API_AulaController::class, 'listar']);
Route::get('/aulas/{id}', [API_AulaController::class, 'ver']);
Route::patch('/aulas/{id}', [API_AulaController::class, 'actualizar']);
Route::delete('/aulas/{id}', [API_AulaController::class, 'eliminar']);


// 👥 Grupos
Route::post('/grupos', [API_GrupoController::class, 'guardar']);
Route::get('/grupos', [API_GrupoController::class, 'listar']);
Route::get('/grupos/{id}', [API_GrupoController::class, 'ver']);
Route::patch('/grupos/{id}', [API_GrupoController::class, 'actualizar']);
Route::delete('/grupos/{id}', [API_GrupoController::class, 'eliminar']);


// 📅 Reservas
Route::get('/obtener-reservas', [API_ReservaController::class, 'listarDetallado']);
Route::patch('/aceptar-reserva/{id}', action: [API_ReservaController::class, 'aceptarReserva']);
Route::post('/reservas', [API_ReservaController::class, 'guardar']);
Route::get('/reservas', [API_ReservaController::class, 'listar']);
Route::get('/reservas/{id}', [API_ReservaController::class, 'ver']);
Route::patch('/reservas/{id}', [API_ReservaController::class, 'actualizar']);
Route::delete('/reservas/{id}', [API_ReservaController::class, 'eliminar']);


// 🧾 Tipos de Reserva
Route::post('/tipos-reserva', [API_TipoReservaController::class, 'guardar']);
Route::get('/tipos-reserva', [API_TipoReservaController::class, 'listar']);
Route::get('/tipos-reserva/{id}', [API_TipoReservaController::class, 'ver']);
Route::patch('/tipos-reserva/{id}', [API_TipoReservaController::class, 'actualizar']);
Route::delete('/tipos-reserva/{id}', [API_TipoReservaController::class, 'eliminar']);
