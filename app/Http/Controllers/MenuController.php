<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function inicio() { return view('inicio'); }
    public function menu() { return view('menu'); }
    public function promociones() { return view('promociones'); }
    public function pedido() { return view('pedido'); }
}