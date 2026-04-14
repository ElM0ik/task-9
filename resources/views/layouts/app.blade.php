<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>McDonald's Admin</title>

    {{-- Google Fonts --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

    {{-- Bootstrap 4 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    {{-- NAVBAR SUPERIOR --}}
    <nav class="main-header navbar navbar-expand navbar-dark" style="background-color: #da291c;">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link font-weight-bold" style="color: #ffc72c;">McDonald's Panel</span>
            </li>
        </ul>
    </nav>

    {{-- SIDEBAR --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #1a1a18;">

        <a href="{{ route('inicio') }}" class="brand-link" style="background-color: #da291c;">
            <span class="brand-text font-weight-bold" style="color: #ffc72c; font-size: 1.3rem;">MoikDonald's</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="{{ route('inicio') }}" class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Inicio</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('menu') }}" class="nav-link {{ request()->routeIs('menu') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-hamburger"></i>
                            <p>Menú</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('promociones') }}" class="nav-link {{ request()->routeIs('promociones') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Promociones</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pedido') }}" class="nav-link {{ request()->routeIs('pedido') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Mi Pedido</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    {{-- CONTENIDO PRINCIPAL --}}
    <div class="content-wrapper" style="background-color: #30302e; color: #ffffff;">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0" style="color: #ffc72c;">@yield('titulo')</h1>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="main-footer" style="background-color: #222222; color: #aaaaaa; border-top: 1px solid #444;">
        <strong>Proyecto realizado por Moik Moreno Hytale</strong>
        <div class="float-right d-none d-sm-inline-block">
            McDonald's Panel Admin
        </div>
    </footer>

</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
</body>
</html>