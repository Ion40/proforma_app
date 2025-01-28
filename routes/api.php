<?php

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/api_productos', [APIController::class, 'obtenerProductos'])->name('obtenerProductos');
Route::post('/api_listas', [APIController::class, 'obtenerListas'])->name('obtenerListas');
Route::post('/api_departamentos', [APIController::class, 'obtenerDepartamentos'])->name('obtenerDepartamentos');
Route::post('/api_municipios', [APIController::class, 'obtenerMunicipios'])->name('obtenerMunicipios');
Route::post('/api_save_order', [APIController::class, 'guardarOrdenCompra'])->name('guardarOrdenCompra');
Route::post('/api_obtener_clientes', [APIController::class, 'obtenerClientes'])->name('obtenerClientes');
Route::post('/api_obtener_vendedores', [APIController::class, 'obtenerVendedores'])->name('obtenerVendedores');
