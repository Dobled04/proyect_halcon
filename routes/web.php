<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ClienteController;  // ✅ IMPORTS
use App\Http\Controllers\Admin\PedidoController;   // ✅ IMPORTS
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {
        Route::resource('clientes', ClienteController::class);
        Route::resource('pedidos', PedidoController::class);
    });

Route::get('/home', function () {
    return redirect('/admin/clientes');
})->name('home');
// ==========================================
// RUTAS API TEMPORALES
// ==========================================

Route::prefix('api')->group(function () {
    // Ruta de prueba
    Route::get('/test', function () {
        return response()->json([
            'success' => true,
            'message' => '✅ API funciona correctamente',
            'timestamp' => now()->toDateTimeString()
        ]);
    });
    
    // Rutas de consulta de pedidos
    Route::get('/consulta/{numero}/{cliente}', [App\Http\Controllers\Api\PedidoController::class, 'consultaPublica']);
    Route::get('/consulta', [App\Http\Controllers\Api\PedidoController::class, 'consultaPorQuery']);
});
