@extends('layouts.app')
@section('titulo', $videojuego['nombre'])
@section('contenido')
 <ul>
 <li><strong>Identificador:</strong> {{ $videojuego['id'] }}</li>
 <li><strong>Nombre:</strong> {{ $videojuego['nombre'] }}</li>
 <li><strong>Plataforma:</strong> {{ $videojuego['plataforma'] }}</li>
 <li><strong>Precio:</strong> {{ number_format($videojuego['precio'], 2, ',', '.') }}
€</li>
 </ul>
 <a href="{{ route('videojuegos.index') }}">Volver al catálogo</a>
@endsection