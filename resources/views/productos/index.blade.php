@extends('productos.app')

@section('title', 'Productos')

@section('content')
    <h2>Lista de Productos</h2>

    <ul class="product-list">
        @foreach($productos as $producto)
            <li>
                <a href="{{ route('productos.show', $producto->id) }}">
                    {{ $producto->nombre }} - ${{ $producto->precio }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection

