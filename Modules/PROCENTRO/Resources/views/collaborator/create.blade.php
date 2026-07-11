@extends('procentro::layouts.master')

@push('head')
    @livewireStyles()
@endpush

@push('breadcrumbs')
    @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.index'))
        <li class="breadcrumb-item">
            <a href="{{ route('procentro.'.$current_role.'.collaborator.index') }}"
                class="text-decoration-none text-warning">
                {{ trans('procentro::collaborators.c_collaborators') }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item active">{{ trans('procentro::collaborators.c_registration') }}</li>
@endpush

@section('content')
    <div class="card card-success card-outline elevation-2">
        <div class="card-body">
            <form id="collaborator_form" action="{{ route('procentro.'.$current_role.'.collaborator.store') }}" method="POST" autocomplete="off" onkeydown="return event.key !== 'Enter'">
                @csrf
                {{-- ── Section: Person search ── --}}
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-success fw-bold mb-2 border-bottom border-success pb-1">
                            <i class="fas fa-search me-1"></i>{{ trans('procentro::collaborators.c_search_person') }}
                        </p>
                    </div>
                </div>

                {{-- Livewire person search component --}}
                @livewire('procentro::collaborator.person-search')

            </form>
        </div>

        <!-- Card Footer -->
        <div class="card-footer bg-light d-flex justify-content-end gap-2">
            <a href="{{ route('procentro.'.$current_role.'.collaborator.index') }}" class="btn btn-default">
                <i class="fas fa-times-circle me-1"></i>{{ trans('procentro::collaborators.c_btn_cancel') }}
            </a>
            @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.store'))
                <button type="submit" form="collaborator_form" class="btn btn-success text-white fw-bold">
                    <i class="fas fa-check-circle me-1"></i>{{ trans('procentro::collaborators.c_btn_register') }}
                </button>
            @endif
        </div>

    </div>
@endsection

@push('scripts')

    @livewireScripts()

@endpush
