<?php
namespace App\Http\Controllers;
use App\Models\VideojuegoIP;
use Illuminate\Http\Request;
class VideojuegoIPController extends Controller
{
 // Catálogo temporal: no se utiliza base de datos
 private const VIDEOJUEGOS = [
 [
 'id' => 1,
 'nombre' => 'The Witcher 3: Wild Hunt',
 'plataforma' => 'PC',
 'precio' => 29.99
 ],
 [
 'id' => 2,
 'nombre' => 'God of War Ragnarök',
 'plataforma' => 'PlayStation',
 'precio' => 59.99
 ],
 [
 'id' => 3,
 'nombre' => 'Halo Infinite',
 'plataforma' => 'Xbox',
 'precio' => 39.99
 ],
 [
 'id' => 4,
 'nombre' => 'The Legend of Zelda: Tears of the Kingdom',
 'plataforma' => 'Nintendo Switch',
 'precio' => 59.99
 ],
 [
 'id' => 5,
 'nombre' => 'Cyberpunk 2077',
 'plataforma' => 'PC',
 'precio' => 34.99
 ],
 [
 'id' => 6,
 'nombre' => 'Spider-Man 2',
 'plataforma' => 'PlayStation',
 'precio' => 69.99
 ],
 [
 'id' => 7,
 'nombre' => 'Forza Horizon 5',
 'plataforma' => 'Xbox',
 'precio' => 49.99
 ],
 [
 'id' => 8,
 'nombre' => 'Mario Kart 8 Deluxe',
 'plataforma' => 'Nintendo Switch',
 'precio' => 44.99
 ],
 [
 'id' => 9,
 'nombre' => 'Minecraft',
 'plataforma' => 'PC',
 'precio' => 19.99
 ],
 [
 'id' => 10,
 'nombre' => 'The Last of Us Part II',
 'plataforma' => 'PlayStation',
 'precio' => 39.99
 ]
 ];
 // Permite que otros controladores consulten el catálogo
 public static function obtenerVideojuegos(): array
 {
 return self::VIDEOJUEGOS;
 }
 // Listado de todos los videojuegos
 public function index()
 {
 return view('videojuegos.index', [
 'videojuegos' => self::VIDEOJUEGOS,
 ]);
 }
 // Información de un videojuego concreto
 public function show($id)
 {
 $videojuego = collect(self::VIDEOJUEGOS)->firstWhere('id', (int) $id);
 // Si el identificador no existe, devolvemos un error 404
 abort_if($videojuego === null, 404, 'Videojuego no encontrado');
 return view('videojuegos.show', [
 'videojuego' => $videojuego,
 ]);
 }
 public function plataformas(Request $request)
 {
 $plataforma = trim((string) $request->input('plataforma'));
 // Comparamos sin distinguir mayúsculas y minúsculas
 $resultado = array_filter(
 self::VIDEOJUEGOS,
 fn ($videojuego) => strcasecmp($videojuego['plataforma'], $plataforma) === 0
 );
 return view('videojuegos.plataformas', [
 'videojuegos' => $resultado,
 'plataforma' => $plataforma,
 'plataformas' => VideojuegoIP::PLATAFORMAS,
 ]);
 }
}

