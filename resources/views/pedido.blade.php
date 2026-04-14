@extends('layouts.app')
@section('titulo', 'Mi Pedido')
@section('content')
    <div class="card" style="background-color: #3e3e3b; border: none;">
        <div class="card-body">
            <table class="table" style="color: #cccccc;">
                <thead>
                    <tr style="color: #ffc72c;">
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>🍔 Crazy hamburger</td><td>1</td><td>$99</td></tr>
                    <tr><td>🥔 Papas crudas</td><td>2</td><td>$98</td></tr>
                    <tr><td>🥤 Slurp</td><td>1</td><td>$59</td></tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="color: #ffc72c; font-weight: bold;">Total</td>
                        <td style="color: #ffc72c; font-weight: bold;">$256</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection