<!-- Barra de navegación superior (Navbar) -->
<nav class="main-header navbar navbar-expand navbar-light">
    {{-- Barra superior de navegación lado izquierdo --}}
    <ul class="navbar-nav">
        {{-- Deplegador de barra de navegación izquierda --}}
        <li class="nav-item mx-2">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        {{-- Botón de Inicio --}}
        <li class="nav-item d-none d-sm-inline-block mx-2">
            <a href="{{ route('cefa.procentro.index') }}" class="nav-link @if(Route::is('cefa.procentro.*')) bg-warning rounded elevation-1 @endif">
                {{ trans('procentro::master.public') }}
            </a>
        </li>
        @auth
            {{-- Administrator role --}}
            @if(checkRol('procentro.admin'))
                <li class="nav-item d-none d-sm-inline-block mx-2">
                    <a href="{{ route('procentro.admin.index') }}" class="nav-link @if(Route::is('procentro.admin.*')) bg-warning rounded elevation-1 @endif">
                        {{ trans('procentro::master.admin') }}
                    </a>
                </li>
            @endif
            {{-- Passant role --}}
            @if(checkRol('procentro.passant'))
                <li class="nav-item d-none d-sm-inline-block mx-2">
                    <a href="{{ route('procentro.passant.index') }}" class="nav-link @if(Route::is('procentro.passant.*')) bg-warning rounded elevation-1 @endif">
                        {{ trans('procentro::master.passant') }}
                    </a>
                </li>
            @endif
            {{-- Senaempresa role --}}
            @if(checkRol('procentro.senaempresa'))
                <li class="nav-item d-none d-sm-inline-block mx-2">
                    <a href="{{ route('procentro.senaempresa.index') }}" class="nav-link @if(Route::is('procentro.senaempresa.*')) bg-warning rounded elevation-1 @endif">
                        {{ trans('procentro::master.senaempresa') }}
                    </a>
                </li>
            @endif
        @endauth
    </ul>
    {{-- Top navigation bar left side --}}
    <ul class="navbar-nav ml-auto">
        {{-- User name --}}
        @auth
            <li class="nav-item d-flex align-items-center mx-2 text-secondary">
                <strong>{{ Str::title(strtolower(Auth::user()->person->fullname)) }}</strong>
            </li>
        @endauth
        {{-- Language selector --}}
        <li>
            <div class="nav-item dropdown mx-1">
                {{-- Language button --}}
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="{{ trans('procentro::master.language') }}">
                    <i class="fas fa-globe-americas"></i> {{ session('lang') }}
                </button>
                {{-- Language list --}}
                <ul class="dropdown-menu dropdown-menu-end">
                    {{-- English --}}
                    <li>
                        <a href="{{ url('lang', ['en']) }}" class="dropdown-item">
                            <img src="{{ asset('modules/ptventa/images/flags/estados-unidos.webp') }}" alt="">
                            {{ trans('procentro::master.english') }}
                        </a>
                    </li>
                    {{-- Spanish --}}
                    <li>
                        <a href="{{ url('lang', ['es']) }}" class="dropdown-item">
                            <img src="{{ asset('modules/ptventa/images/flags/colombia.webp') }}" alt="">
                            {{ trans('procentro::master.spanish') }}
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        {{-- Visualizar en pantalla completa --}}
        <li class="nav-item mx-1">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{ trans('procentro::master.full_screen') }}">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
</nav>
