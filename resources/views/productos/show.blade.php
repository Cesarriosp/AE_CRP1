@extends('productos.app')

@section('title', $producto->nombre)

@section('content')
<h2>{{ $producto->nombre }}</h2>
<p>{{ $producto->descripcion }}</p>
<p>Precio: ${{ $producto->precio }}</p>
<p>Stock: {{ $producto->stock }}</p>
<a href="{{ route('productos.index') }}">Volver a la lista</a>
@endsection
