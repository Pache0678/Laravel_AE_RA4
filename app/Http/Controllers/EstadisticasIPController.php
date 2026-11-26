<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class EstadisticasIPController extends Controller
{
 public function __invoke(Request $request)
 {
 $videojuegos = VideojuegoIPController::obtenerVideojuegos();
 $total = count($videojuegos);
 $totalPlataformas = count(array_unique(array_column($videojuegos, 'plataforma')));
 $precioMedio = $total > 0
 ? array_sum(array_column($videojuegos, 'precio')) / $total
 : 0;
 return view('estadisticas', [
 'total' => $total,
 'totalPlataformas' => $totalPlataformas,
 'precioMedio' => $precioMedio,
 ]);
 }
}
