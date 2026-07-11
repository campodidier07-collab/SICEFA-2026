@extends('procentro::layouts.master')

@push('breadcrumbs')
    @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.index'))
        <li class="breadcrumb-item">
            <a href="{{ route('procentro.'.$current_role.'.collaborator.index') }}"
                class="text-decoration-none text-warning">
                {{ trans('procentro::collaborators.e_collaborators') }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item active">{{ trans('procentro::collaborators.e_update') }}</li>
@endpush

@section('content')
    <div class="card card-warning card-outline elevation-2">
        <div class="card-body">
            <form id="collaborator_form" action="{{ route('procentro.'.$current_role.'.collaborator.update', $collaborator) }}" method="POST" autocomplete="off" onkeydown="return event.key !== 'Enter'">
                @csrf
                @method('PUT')

                {{-- ── Section: Identification (read-only) ── --}}
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-warning fw-bold mb-2 border-bottom border-warning pb-1">
                            <i class="fas fa-id-card me-1"></i>{{ trans('procentro::collaborators.e_identification') }}
                        </p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    {{-- Document type (read-only) --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">{{ trans('procentro::collaborators.e_document_type') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-file-alt"></i></span>
                            <input type="text" class="form-control" value="{{ $collaborator->person->document_type }}" disabled>
                        </div>
                    </div>
                    {{-- Document number (read-only) --}}
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">{{ trans('procentro::collaborators.e_document_number') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-id-card"></i></span>
                            <input type="text" class="form-control" value="{{ $collaborator->person->document_number }}" disabled>
                        </div>
                    </div>
                </div>

                {{-- ── Section: Basic information (editable) ── --}}
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-warning fw-bold mb-2 border-bottom border-warning pb-1">
                            <i class="fas fa-info-circle me-1"></i>{{ trans('procentro::collaborators.e_basic_information') }}
                        </p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    {{-- First name --}}
                    <div class="col-12 col-md-4">
                        <label for="first_name" class="form-label fw-semibold">
                            {{ trans('procentro::collaborators.e_first_name') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                            <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                placeholder="{{ trans('procentro::collaborators.e_first_name_placeholder') }}"
                                maxlength="100" value="{{ old('first_name', $collaborator->person->first_name) }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- First last name --}}
                    <div class="col-12 col-md-4">
                        <label for="first_last_name" class="form-label fw-semibold">
                            {{ trans('procentro::collaborators.e_first_last_name') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                            <input type="text" name="first_last_name" class="form-control @error('first_last_name') is-invalid @enderror"
                                placeholder="{{ trans('procentro::collaborators.e_first_last_name_placeholder') }}"
                                maxlength="100" value="{{ old('first_last_name', $collaborator->person->first_last_name) }}" required>
                            @error('first_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Second last name --}}
                    <div class="col-12 col-md-4">
                        <label for="second_last_name" class="form-label fw-semibold">
                            {{ trans('procentro::collaborators.e_second_last_name') }}
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                            <input type="text" name="second_last_name" class="form-control @error('second_last_name') is-invalid @enderror"
                                placeholder="{{ trans('procentro::collaborators.e_second_last_name_placeholder') }}"
                                maxlength="100" value="{{ old('second_last_name', $collaborator->person->second_last_name) }}">
                            @error('second_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- ── Section: Collaborator data ── --}}
                <div class="row mb-1">
                    <div class="col-12">
                        <p class="text-warning fw-bold mb-2 border-bottom border-warning pb-1">
                            <i class="fas fa-user-tag me-1"></i>{{ trans('procentro::collaborators.e_collaborator_data') }}
                        </p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    {{-- Type --}}
                    <div class="col-12 col-md-6">
                        <label for="type" class="form-label fw-semibold">
                            {{ trans('procentro::collaborators.e_type') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-briefcase"></i></span>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="Trabajador" {{ old('type', $collaborator->type) == 'Trabajador' ? 'selected' : '' }}>{{ trans('procentro::collaborators.e_type_worker') }}</option>
                                <option value="Pasante" {{ old('type', $collaborator->type) == 'Pasante' ? 'selected' : '' }}>{{ trans('procentro::collaborators.e_type_intern') }}</option>
                                <option value="Apoyo" {{ old('type', $collaborator->type) == 'Apoyo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.e_type_support') }}</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Status --}}
                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label fw-semibold">
                            {{ trans('procentro::collaborators.e_status') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-toggle-on"></i></span>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Activo" {{ old('status', $collaborator->status) == 'Activo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.e_status_active') }}</option>
                                <option value="Inactivo" {{ old('status', $collaborator->status) == 'Inactivo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.e_status_inactive') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

            </form>
        </div>

        <!-- Card Footer -->
        <div class="card-footer bg-light d-flex justify-content-end gap-2">
            @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.index'))
                <a href="{{ route('procentro.'.$current_role.'.collaborator.index') }}" class="btn btn-default">
                    <i class="fas fa-times-circle me-1"></i>{{ trans('procentro::collaborators.e_btn_cancel') }}
                </a>
            @endauth
            @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.update'))
                <button type="submit" form="collaborator_form" class="btn btn-warning text-white fw-bold">
                    <i class="fas fa-edit me-1"></i>{{ trans('procentro::collaborators.e_btn_update') }}
                </button>
            @endif
        </div>

    </div>
@endsection
