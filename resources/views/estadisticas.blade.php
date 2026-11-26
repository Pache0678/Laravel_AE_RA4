@extends('layouts.app')
@section('titulo', 'Estadísticas del catálogo')
@section('contenido')
 <ul>
 <li><strong>Número total de videojuegos:</strong> {{ $total }}</li>
 <li><strong>Plataformas diferentes:</strong> {{ $totalPlataformas }}</li>
 <li><strong>Precio medio:</strong> {{ number_format($precioMedio, 2, ',', '.') }}
€</li>
 </ul>
@endsection