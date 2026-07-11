{{-- Opciones de navegación izquierda --}}
<aside class="main-sidebar sidebar-light-warning elevation-4">
    {{-- Botón del módulo --}}
    <a href="{{ route('cefa.procentro.index') }}" class="brand-link text-decoration-none">
        <img src="{{ asset('modules/PROCENTRO/images/app_logo.svg') }}" class="brand-image" alt="{{ trans('procentro::master.module_logo') }}">
        <span class="brand-text font-weight-bold">{{ trans('procentro::master.module_name') }}</span>
    </a>
    <!-- Barra de navegación izquierda -->
    <div class="sidebar">
        {{-- Sesión de usuario --}}
        <div class="user-panel mt-3 pb-3 mb-1 d-flex">
            {{-- Imagen de usuario --}}
            <div class="image">
                @if (isset(Auth::user()->person->avatar))
                    <img src="{{ asset('storage/' . Auth::user()->person->avatar) }}"class="img-circle elevation-2" alt="{{ trans('procentro::master.user_image') }}">
                @else
                    <img src="{{ asset('modules/sica/images/blanco.png') }}" class="img-circle elevation-2" alt="{{ trans('procentro::master.user_image') }}">
                @endif
            </div>
            @guest
                {{-- Link iniciar sesión --}}
                <div class="col info info-user">
                    <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="d-block custom-color" style="text-decoration: none">{{ trans('procentro::master.login') }}</a>
                </div>
                {{-- Botón iniciar sesión --}}
                <div class="col-auto info float-right ">
                    <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="d-block" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ trans('procentro::master.login') }}">
                        <i class="fas fa-sign-in-alt"></i>
                    </a>
                </div>
            @else
                <div class="col info info-user">
                    {{-- Usuario --}}
                    <div data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ Auth::user()->person->first_name }} {{ Auth::user()->person->first_last_name }} {{ Auth::user()->person->second_last_name }}">
                        <div>{{ Auth::user()->nickname }}</div>
                    </div>
                    {{-- Rol del usuario --}}
                    <div class="small">
                        <em>{{ Auth::user()->roles[0]->name }}</em>
                    </div>
                </div>

                <div class="col-auto info float-right mt-2">
                    <a href="{{ route('logout') }}" class="d-block" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ trans('procentro::master.log_out') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            @endguest
        </div>
        {{-- Opción: Volver a SICEFA --}}
        <div class="user-panel d-flex">
            <ul class="nav nav-pills nav-sidebar flex-column">
                <li class="nav-item">
                    <a href="{{ route('cefa.welcome') }}" class="nav-link">
                        <i class="nav-icon fas fa-puzzle-piece"></i>
                        <p>{{ trans('procentro::master.back_to_sicefa') }}</p>
                    </a>
                </li>
            </ul>
        </div>
        <!-- Operational options menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                {{-- Public options menu --}}
                @if(Route::is('cefa.procentro.*'))
                    {{-- Homepage --}}
                    <li class="nav-item">
                        <a href="{{ route('cefa.procentro.index') }}"
                            class="nav-link {{ !Route::is('cefa.procentro.index') ?: 'active' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>{{ trans('procentro::master.homepage') }}</p>
                        </a>
                    </li>
                    {{-- Developers --}}
                    {{-- <li class="nav-item">
                        <a href="#{{ route('cefa.procentro.devs') }}"
                            class="nav-link {{ !Route::is('cefa.procentro.devs') ?: 'active' }}">
                            <i class="nav-icon fas fa-code"></i>
                            <p>{{ trans('procentro::master.developers') }}</p>
                        </a>
                    </li> --}}
                    {{-- About --}}
                    {{-- <li class="nav-item">
                        <a href="#{{ route('cefa.procentro.info') }}"
                            class="nav-link {{ !Route::is('cefa.procentro.info') ?: 'active' }}">
                            <i class="nav-icon fas fa-info"></i>
                            <p>{{ trans('procentro::master.about_us') }}</p>
                        </a>
                    </li> --}}
                @endif

                {{-- Administrator role options menu --}}
                @if(Route::is('procentro.admin.*'))
                {{-- Control panel --}}
                    @if(Auth::user()->havePermission('procentro.admin.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.admin.index') }}" class="nav-link {{ !Route::is('procentro.admin.index') ?: 'active' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>{{ trans('procentro::master.dashboard') }}</p>
                            </a>
                        </li>
                    @endif
                    {{-- Activities --}}
                    @if(Auth::user()->havePermission('procentro.admin.activity.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.admin.activity.index') }}" class="nav-link {{ !Route::is('procentro.admin.activity.*') ?: 'active' }}">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>{{ trans('procentro::master.activities') }}</p>
                            </a>
                        </li>
                    @endif
                    {{-- Collaborators --}}
                    @if(Auth::user()->havePermission('procentro.admin.collaborator.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.admin.collaborator.index') }}" class="nav-link {{ !Route::is('procentro.admin.collaborator.*') ?: 'active' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>{{ trans('procentro::master.collaborators') }}</p>
                            </a>
                        </li>
                    @endif
                @endif

                {{-- Passant role options menu --}}
                @if(Route::is('procentro.passant.*'))
                    @if(Auth::user()->havePermission('procentro.passant.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.passant.index') }}"
                                class="nav-link {{ !Route::is('procentro.passant.index') ?: 'active' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>{{ trans('procentro::master.dashboard') }}</p>
                            </a>
                        </li>
                    @endif
                    {{-- Activities --}}
                    @if(Auth::user()->havePermission('procentro.passant.activity.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.passant.activity.index') }}" class="nav-link {{ !Route::is('procentro.passant.activity.*') ?: 'active' }}">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>{{ trans('procentro::master.activities') }}</p>
                            </a>
                        </li>
                    @endif
                    {{-- Collaborators --}}
                    @if(Auth::user()->havePermission('procentro.passant.collaborator.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.passant.collaborator.index') }}" class="nav-link {{ !Route::is('procentro.passant.collaborator.*') ?: 'active' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>{{ trans('procentro::master.collaborators') }}</p>
                            </a>
                        </li>
                    @endif
                @endif

                {{-- Senaempresa role opcions menu --}}
                @if(Route::is('procentro.senaempresa.*'))
                    @if(Auth::user()->havePermission('procentro.senaempresa.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.senaempresa.index') }}"
                                class="nav-link {{ !Route::is('procentro.senaempresa.index') ?: 'active' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>{{ trans('procentro::master.dashboard') }}</p>
                            </a>
                        </li>
                    @endif
                    {{-- Activities --}}
                    @if(Auth::user()->havePermission('procentro.senaempresa.activity.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.senaempresa.activity.index') }}" class="nav-link {{ !Route::is('procentro.senaempresa.activity.*') ?: 'active' }}">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>{{ trans('procentro::master.activities') }}</p>
                            </a>
                        </li>
                    @endif
                    {{-- Collaborators --}}
                    @if(Auth::user()->havePermission('procentro.senaempresa.collaborator.index'))
                        <li class="nav-item">
                            <a href="{{ route('procentro.senaempresa.collaborator.index') }}" class="nav-link {{ !Route::is('procentro.senaempresa.collaborator.*') ?: 'active' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>{{ trans('procentro::master.collaborators') }}</p>
                            </a>
                        </li>
                    @endif
                @endif
            </ul>
        </nav>
    </div>
</aside>
