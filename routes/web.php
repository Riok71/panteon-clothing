<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\AdminController;

// tienda principal
Route::get('/', [TiendaController::class, 'index']);

// login y registro
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/registro', [AuthController::class, 'registroForm']);
Route::post('/registro', [AuthController::class, 'registro']);
Route::post('/logout', [AuthController::class, 'logout']);

// carrito y compras
Route::get('/carrito', [CarritoController::class, 'index']);
Route::post('/carrito/agregar', [CarritoController::class, 'agregar']);
Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar']);
Route::post('/carrito/comprar', [CarritoController::class, 'comprar']);

// panel de administrador
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin/productos', [AdminController::class, 'crearProducto']);
Route::delete('/admin/productos/{id}', [AdminController::class, 'eliminarProducto']);
Route::post('/admin/inventario/{id}', [AdminController::class, 'actualizarStock']);
Route::post('/admin/pedidos/{id}', [AdminController::class, 'actualizarEstadoPedido']);
Route::post('/admin/productos/{id}/precio', [AdminController::class, 'actualizarPrecio']);
Route::post('/admin/productos/{id}/nombre', [AdminController::class, 'actualizarNombre']);