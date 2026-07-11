@extends('procentro::layouts.master')

@push('head')
    @livewireStyles()
@endpush

@push('breadcrumbs')
    @if (Auth::user()->havePermission('procentro.'.$current_role.'.activity.index'))
        <li class="breadcrumb-item">
            <a href="{{ route('procentro.'.$current_role.'.activity.index') }}"
                class="text-decoration-none text-warning">
                {{ trans('procentro::activities.e_activities') }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item active">{{ trans('procentro::activities.e_update') }}</li>
@endpush

@section('content')
    <div class="card card-warning card-outline elevation-2">
        <div class="card-body">
            <form id="activity_form" action="{{ route('procentro.'.$current_role.'.activity.update', $activity) }}" method="POST" autocomplete="off" onkeydown="return event.key !== 'Enter'">
                @csrf
                @method('PUT')
                <!-- ── Section: Basic information ── -->
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-warning fw-bold mb-2 border-bottom border-warning pb-1">
                            <i class="fas fa-info-circle me-1"></i>{{ trans('procentro::activities.e_basic_information') }}
                        </p>
                    </div>
                </div>

                <div class="row g-3 mb-4">

                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" id="name" class="form-label fw-semibold">
                            {{ trans('procentro::activities.e_name') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-tag"></i></span>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="{{ trans('procentro::activities.e_name_placeholder') }}" maxlength="100" value="{{ old('name', $activity->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>{{ trans('procentro::activities.e_name_reminder') }}.
                        </small>
                    </div>

                    <!-- Period -->
                    <div class="col-12 col-md-6">
                        <label for="period" class="form-label fw-semibold">
                            {{ trans('procentro::activities.e_period') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-calendar-alt"></i></span>
                            <input type="text" name="period" class="form-control @error('period') is-invalid @enderror" placeholder="{{ trans('procentro::activities.e_period_placeholder') }}" maxlength="20" autocomplete="on" value="{{ old('period', $activity->period) }}" required>
                            @error('period')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>{{ trans('procentro::activities.e_period_reminder') }}.
                        </small>
                    </div>

                </div>

                <!-- ── Section: Classification ── -->
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-warning fw-bold mb-2 border-bottom border-warning pb-1">
                            <i class="fas fa-filter me-1"></i>{{ trans('procentro::activities.e_classification') }}
                        </p>
                    </div>
                </div>

                <div class="row g-3 mb-4">

                    <div class="col-12 col-md-6">
                        <!-- Productive area -->
                        <div class="mb-3">
                            <label for="sector" class="form-label fw-semibold">
                                {{ trans('procentro::activities.e_pa') }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" name="sector" class="form-control" value="{{ $activity->productive_unit->sector->name }}" disabled>
                            </div>
                        </div>

                        <!-- Productive unit -->
                        <div>
                            <label for="productive_unit_id" class="form-label fw-semibold">
                                {{ trans('procentro::activities.e_pu') }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-network-wired"></i></span>
                                <input type="text" name="productive_unit" class="form-control" value="{{ $activity->productive_unit->name }}" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-12 col-md-6">
                        <label for="description" class="form-label fw-semibold">
                            {{ trans('procentro::activities.e_description') }} <span class="text-danger">*</span>
                        </label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" placeholder="{{ trans('procentro::activities.e_description_placeholder') }}…" maxlength="300" rows="4" required>{{ old('description', $activity->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <span id="desc-count">0</span>/300 {{ trans('procentro::activities.e_characters') }}
                        </small>
                    </div>
                </div>

            </form>
        </div>

        <!-- Card Footer -->
        <div class="card-footer bg-light d-flex justify-content-end gap-2">
            @if (Auth::user()->havePermission('procentro.'.$current_role.'.activity.index'))
                <a href="{{ route('procentro.'.$current_role.'.activity.index') }}" class="btn btn-default">
                    <i class="fas fa-times-circle me-1"></i>{{ trans('procentro::activities.e_btn_cancel') }}
                </a>
            @endauth
            @if (Auth::user()->havePermission('procentro.'.$current_role.'.activity.update'))
                <button type="submit" form="activity_form" class="btn btn-warning text-white fw-bold">
                    <i class="fas fa-edit me-1"></i>{{ trans('procentro::activities.e_btn_update') }}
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

        // Set initial count
        $(document).ready(function () {
            $('#desc-count').text($('textarea[name="description"]').val().length);
        });
    </script>
@endpush