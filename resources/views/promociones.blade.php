@extends('layouts.app')
@section('titulo', 'Promociones')
@section('content')
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card" style="background-color: #3e3e3b; border-left: 4px solid #da291c;">
                <div class="card-body">
                    <span style="color: #da291c; font-size: 0.8rem; font-weight: bold;">1.5X2 HOY</span>
                    <h5 style="color: #ffffff;">1.5 Hamburguejas al vapor por el precio de 2</h5>
                    <p style="color: #cccccc;">Válido lunes y miércoles en restaurante.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card" style="background-color: #3e3e3b; border-left: 4px solid #ffc72c;">
                <div class="card-body">
                    <span style="color: #ffc72c; font-size: 0.8rem; font-weight: bold;">COMBO ESPECIAL</span>
                    <h5 style="color: #ffffff;">Cajita de schrödinger $129/$228 (El precio pasara ser uno de los dos al momento de hacer el cóbro)</h5>
                    <p style="color: #cccccc;">Crazy hamburger/Pollo de Don Pollo (El contenido esta en superposicion cuantica hasta abrir la caja)</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card" style="background-color: #3e3e3b; border-left: 4px solid #28a745;">
                <div class="card-body">
                    <span style="color: #28a745; font-size: 0.8rem; font-weight: bold;">NUEVO</span>
                    <h5 style="color: #ffffff;">McFlurry gratis si le ganas en PvP al cajero</h5>
                    <p style="color: #cccccc;">Asegurate de poner pared 👻</p>
                </div>
            </div>
        </div>
    </div>
@endsection