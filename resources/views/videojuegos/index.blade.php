@extends('layouts.app')
@section('titulo', 'Catálogo de videojuegos')
@section('contenido')
 @include('videojuegos.tabla')
@endsection
