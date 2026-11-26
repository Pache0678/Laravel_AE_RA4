@extends('layouts.app')
@section('titulo', 'Videojuegos por plataforma')
@section('contenido')
 <p>
 Elige una plataforma:
 @foreach ($plataformas as $opcion)
 <a href="{{ route('videojuegos.plataformas', ['plataforma' =>
$opcion]) }}">{{ $opcion }}</a>
 @if (! $loop->last) | @endif
 @endforeach
 </p>
 @if ($plataforma === '')
 <p>No has seleccionado ninguna plataforma.</p>
 @elseif (count($videojuegos) === 0)
 <p>No hay videojuegos para la plataforma "{{ $plataforma }}".</p>
 @else
 <h2>Resultados para: {{ $plataforma }}</h2>
 @include('videojuegos.tabla')
 @endif
@endsection
