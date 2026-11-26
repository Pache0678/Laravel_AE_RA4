<?php
use App\Http\Controllers\EstadisticasIPController;
use App\Http\Controllers\VideojuegoIPController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
 return view('welcome');
});
Route::prefix('videojuegos')->group(function () {
 Route::get('/', [VideojuegoIPController::class, 'index'])
 ->name('videojuegos.index');
 Route::get('/plataformas', [VideojuegoIPController::class, 'plataformas'])
 ->name('videojuegos.plataformas');
 Route::get('/{id}', [VideojuegoIPController::class, 'show'])
 ->whereNumber('id')
 ->name('videojuegos.show');
});
Route::get('/estadisticas', EstadisticasIPController::class)
    ->middleware('auth')
    ->name('estadisticas');

// Destino de los usuarios sin sesión (no es un login real)
Route::get('/login', function () {
    return 'Acceso restringido: debes iniciar sesión.';
})->name('login');
