@extends('layouts.app')
@section('titulo', 'Menú')
@section('content')
    <div class="row">
        @foreach([
            ['emoji' => '🍔', 'nombre' => 'Crazy hamburger', 'precio' => '$99', 'desc' => 'para mi es normal hamburger::guason::'],
            ['emoji' => '🥔', 'nombre' => 'Papas crudas', 'precio' => '$49', 'desc' => 'Freirlas está sobrevalorado'],
            ['emoji' => '🍗', 'nombre' => 'Pollo de Don Pollo', 'precio' => '$79', 'desc' => 'Salsa, y picante. Mhhhmmh'],
            ['emoji' => '🥤', 'nombre' => 'Slurp', 'precio' => '$59', 'desc' => 'Es el de fornais!'],
            ['emoji' => '🥤', 'nombre' => 'Granja de piedra', 'precio' => '$35', 'desc' => 'Coca-Cola'],
        ] as $item)
        <div class="col-md-4 mb-3">
            <div class="card" style="background-color: #3e3e3b; border: none;">
                <div class="card-body">
                    <h4>{{ $item['emoji'] }}</h4>
                    <h5 style="color: #ffc72c;">{{ $item['nombre'] }}</h5>
                    <p style="color: #cccccc;">{{ $item['desc'] }}</p>
                    <span class="badge" style="background-color: #da291c; color: white; font-size: 0.9rem;">{{ $item['precio'] }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection