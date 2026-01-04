<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;



//-------------------------------------
//          U S U A R I O S
//-------------------------------------
//autenticación de usuario e inicio de sesión
Route::post('/login', [AuthController::class, 'login']);

//se usará al recargar páginas para validar el inicio de sesión
Route::middleware('auth:sanctum')->get('/me', function (Request $request){
    return response ()->json([
        'user'=> $request ->user()
    ]);
});

//se usará para el logout del usuario
Route::middleware('auth:sanctum')->post('/logout',[AuthController::class, 'logout']);

//acceso para admin
Route::middleware(['auth:sanctum', 'admin'])->get('/admin-test',function(){
    return response()->json([
        'message'=> 'Acceso concedido: eres usuario Admin'
    ]);
});

//-------------------------------------
//          P R O D U C T O
//-------------------------------------
//mostrar productos
Route::get('/products', [ProductController::class, 'index']);
//mostrar producto específico
Route::get('/products/{product}', [ProductController::class, 'show']);

//solo vistas de administrador
Route::middleware(['auth:sanctum', 'admin'])->group(function(){
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
});
