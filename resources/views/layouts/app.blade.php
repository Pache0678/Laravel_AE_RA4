<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>@yield('titulo') - Tienda de videojuegos</title>
 <style>
 body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0
15px; }
 nav a { margin-right: 15px; }
 table { width: 100%; border-collapse: collapse; }
 th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
 th { background: #f2f2f2; }
 </style>
</head>
<body>
 <nav>
 <a href="{{ route('videojuegos.index') }}">Catálogo</a>
 <a href="{{ route('videojuegos.plataformas') }}">Plataformas</a>
 <a href="{{ route('estadisticas') }}">Estadísticas</a>
 </nav>
 <h1>@yield('titulo')</h1>
 @yield('contenido')
</body>
</html>