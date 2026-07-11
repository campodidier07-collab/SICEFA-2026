<!DOCTYPE html>
<html lang="es">
    <head>
        @include('procentro::layouts.partials.head')
        @stack('head')
    </head>
    <body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
        <div class="wrapper">
            {{-- Barra de opciones superior --}}
            @include('procentro::layouts.partials.navbar')
            <!-- Barra de opciones izquierda -->
            @include('procentro::layouts.partials.sidebar')
            {{-- Contenido de la página --}}
            <div class="content-wrapper">
                <!-- Cabezera de la página -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            {{-- Título del contenido --}}
                            <div class="col-sm-6">
                                <h1 class="m-0">{{ $view['title_view'] }}</h1>
                            </div>
                            {{-- Ruta de navegación --}}
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('cefa.procentro.index') }}" class="text-decoration-none text-warning">
                                            <strong>{{ trans('procentro::master.module_name') }}</strong>
                                        </a>
                                    </li>
                                    @stack('breadcrumbs')
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Contenido principal de la págna --}}
                <div class="content">
                    <div class="container-fluid">
                        @section('content') @show
                    </div>
                </div>
            </div>
            {{-- Pie de página --}}
            @include('procentro::layouts.partials.footer')
        </div>
        {{-- Scripts requeridos --}}
        @include('procentro::layouts.partials.scripts')
        @stack('scripts')
    </body>
</html>
