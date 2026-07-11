@extends('procentro::layouts.master')

@push('head')
    @livewireStyles()
@endpush

@push('breadcrumbs')
    @if (Auth::user()->havePermission('procentro.'.$current_role.'.activity.index'))
        <li class="breadcrumb-item">
            <a href="{{ route('procentro.'.$current_role.'.activity.index') }}"
                class="text-decoration-none text-warning">
                {{ trans('procentro::activities.c_activities') }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item active">{{ trans('procentro::activities.c_registration') }}</li>
@endpush

@section('content')
    <div class="card card-success card-outline elevation-2">
        <div class="card-body">
            <form id="activity_form" action="{{ route('procentro.'.$current_role.'.activity.store') }}" method="POST" autocomplete="off">
                @csrf 
                <!-- ── Section: Basic information ── -->
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-success fw-bold mb-2 border-bottom border-success pb-1">
                            <i class="fas fa-info-circle me-1"></i>{{ trans('procentro::activities.c_basic_information') }}
                        </p>
                    </div>
                </div>

                <div class="row g-3 mb-4">

                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" id="name" class="form-label fw-semibold">
                            {{ trans('procentro::activities.c_name') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-tag"></i></span>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="{{ trans('procentro::activities.c_name_placeholder') }}" maxlength="100" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>{{ trans('procentro::activities.c_name_reminder') }}.
                        </small>
                    </div>

                    <!-- Period -->
                    <div class="col-12 col-md-6">
                        <label for="period" class="form-label fw-semibold">
                            {{ trans('procentro::activities.c_period') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-calendar-alt"></i></span>
                            <input type="text" name="period" class="form-control @error('period') is-invalid @enderror" placeholder="{{ trans('procentro::activities.c_period_placeholder') }}" maxlength="20" autocomplete="on" value="{{ old('period') }}" required>
                            @error('period')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>{{ trans('procentro::activities.c_period_reminder') }}.
                        </small>
                    </div>

                </div>

                <!-- ── Section: Classification ── -->
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-success fw-bold mb-2 border-bottom border-success pb-1">
                            <i class="fas fa-filter me-1"></i>{{ trans('procentro::activities.c_classification') }}
                        </p>
                    </div>
                </div>

                {{-- Productive area and productive unit selectors --}}
                @livewire('procentro::activity.create')

            </form>
        </div>

        <!-- Card Footer -->
        <div class="card-footer bg-light d-flex justify-content-end gap-2">
            <a href="{{ route('procentro.'.$current_role.'.activity.index') }}" class="btn btn-default">
                <i class="fas fa-times-circle me-1"></i>{{ trans('procentro::activities.c_btn_cancel') }}
            </a>
            @if (Auth::user()->havePermission('procentro.'.$current_role.'.activity.store'))
                <button type="submit" form="activity_form" class="btn btn-success text-white fw-bold">
                    <i class="fas fa-check-circle me-1"></i>{{ trans('procentro::activities.c_btn_register') }}
                </button>
            @endif
        </div>

    </div>
@endsection

@push('scripts')
    
    @livewireScripts()

    <script>
        // Force first character to uppercase and the rest to lowercase in real time
        $(document).on('input', 'input[name="name"], input[name="period"]', function () {
            const val = $(this).val();
            if (val.length === 0) return;
            $(this).val(val.charAt(0).toUpperCase() + val.slice(1).toLowerCase());
        }); 

        // Update description character count
        $(document).on('input', 'textarea[name="description"]', function () {
            $('#desc-count').text($(this).val().length);
        });

        // Restore checkbox state after failed validation return 
        $(document).ready(function () {
            const all_units_checked = @json(session('all_productive_units', false));
            if (all_units_checked) {
                $('#all_productive_units').prop('checked', true);
                $('#productive_unit_id').prop('disabled', true).find('option').prop('selected', false);
            }
        });

        // Toggle productive unit select based on "all units" checkbox
        $(document).on('change', '#all_productive_units', function () {
            const $select = $('#productive_unit_id');
            if ($(this).is(':checked')) {
                $select.prop('disabled', true).find('option').prop('selected', false);
            } else {
                $select.prop('disabled', false);
            }
        });
    </script>
@endpush
