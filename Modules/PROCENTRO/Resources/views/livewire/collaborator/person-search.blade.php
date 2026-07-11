<div>
    {{-- ── Section: Person search ── --}}
    <div class="row g-3 mb-4">

        {{-- Document number search --}}
        <div class="col-12 col-md-6">
            <label for="document_number" class="form-label fw-semibold">
                {{ trans('procentro::collaborators.c_document_number') }} <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="fas fa-id-card"></i></span>
                <input type="number" wire:model="document_number" name="document_number"
                    class="form-control @error('document_number') is-invalid @enderror"
                    placeholder="{{ trans('procentro::collaborators.c_document_number_placeholder') }}"
                    value="{{ old('document_number') }}">
                <button type="button" class="btn btn-success" wire:click="searchPerson"
                    wire:loading.attr="disabled" wire:target="searchPerson">
                    <i class="fas fa-search" wire:loading.class="d-none" wire:target="searchPerson"></i>
                    <i class="fas fa-spinner fa-spin d-none" wire:loading.class.remove="d-none" wire:target="searchPerson"></i>
                    {{ trans('procentro::collaborators.c_btn_search') }}
                </button>
                @error('document_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>{{ trans('procentro::collaborators.c_document_number_reminder') }}.
            </small>
        </div>

    </div>

    {{-- ── Results section ── --}}
    @if($searched)

        @if($person_exists)
            {{-- Person found - show read-only data --}}
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <div>{!! trans('procentro::collaborators.c_person_found') !!}</div>
            </div>
            <input type="hidden" name="person_exists" value="1">
            <input type="hidden" name="person_id" value="{{ $person->id }}">
            <input type="hidden" name="document_number" value="{{ $person->document_number }}">

            <div class="row g-3 mb-4">
                {{-- Document type --}}
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">{{ trans('procentro::collaborators.c_document_type') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-file-alt"></i></span>
                        <input type="text" class="form-control" value="{{ $person->document_type }}" disabled>
                    </div>
                </div>
                {{-- Document number --}}
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">{{ trans('procentro::collaborators.c_document_number') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-id-card"></i></span>
                        <input type="text" class="form-control" value="{{ $person->document_number }}" disabled>
                    </div>
                </div>
                {{-- Full name --}}
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">{{ trans('procentro::collaborators.c_full_name') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" value="{{ $person->full_name }}" disabled>
                    </div>
                </div>
            </div>

            {{-- ── Section: Collaborator data ── --}}
            <div class="row mb-1">
                <div class="col-12">
                    <p class="text-success fw-bold mb-2 border-bottom border-success pb-1">
                        <i class="fas fa-user-tag me-1"></i>{{ trans('procentro::collaborators.c_collaborator_data') }}
                    </p>
                </div>
            </div>

            <div class="row g-3 mb-4">
                {{-- Type --}}
                <div class="col-12 col-md-6">
                    <label for="type" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_type') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-briefcase"></i></span>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">{{ trans('procentro::collaborators.c_select_option') }}</option>
                            <option value="Trabajador" {{ old('type') == 'Trabajador' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_type_worker') }}</option>
                            <option value="Pasante" {{ old('type') == 'Pasante' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_type_intern') }}</option>
                            <option value="Apoyo" {{ old('type') == 'Apoyo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_type_support') }}</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- Status --}}
                <div class="col-12 col-md-6">
                    <label for="status" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_status') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-toggle-on"></i></span>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Activo" {{ old('status', 'Activo') == 'Activo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_status_active') }}</option>
                            <option value="Inactivo" {{ old('status') == 'Inactivo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_status_inactive') }}</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

        @else
            {{-- Person NOT found - show full registration form --}}
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <div>{!! trans('procentro::collaborators.c_person_not_found') !!}</div>
            </div>
            <input type="hidden" name="person_exists" value="0">

            {{-- ── Section: Person basic data ── --}}
            <div class="row mb-1">
                <div class="col-12">
                    <p class="text-success fw-bold mb-2 border-bottom border-success pb-1">
                        <i class="fas fa-user-plus me-1"></i>{{ trans('procentro::collaborators.c_new_person_data') }}
                    </p>
                </div>
            </div>

            <div class="row g-3 mb-4">
                {{-- Document type --}}
                <div class="col-12 col-md-6">
                    <label for="document_type" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_document_type') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-file-alt"></i></span>
                        <select name="document_type" class="form-select @error('document_type') is-invalid @enderror" required>
                            <option value="">{{ trans('procentro::collaborators.c_select_option') }}</option>
                            <option value="Cédula de ciudadanía" {{ old('document_type') == 'Cédula de ciudadanía' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_doc_cc') }}</option>
                            <option value="Tarjeta de identidad" {{ old('document_type') == 'Tarjeta de identidad' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_doc_ti') }}</option>
                            <option value="Cédula de extranjería" {{ old('document_type') == 'Cédula de extranjería' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_doc_ce') }}</option>
                            <option value="Pasaporte" {{ old('document_type') == 'Pasaporte' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_doc_pp') }}</option>
                        </select>
                        @error('document_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- Document number (read-only, comes from search) --}}
                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_document_number') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-id-card"></i></span>
                        <input type="number" name="document_number" class="form-control @error('document_number') is-invalid @enderror"
                            value="{{ $document_number }}" readonly>
                        @error('document_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- First name --}}
                <div class="col-12 col-md-4">
                    <label for="first_name" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_first_name') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                            placeholder="{{ trans('procentro::collaborators.c_first_name_placeholder') }}"
                            maxlength="100" value="{{ old('first_name') }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- First last name --}}
                <div class="col-12 col-md-4">
                    <label for="first_last_name" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_first_last_name') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                        <input type="text" name="first_last_name" class="form-control @error('first_last_name') is-invalid @enderror"
                            placeholder="{{ trans('procentro::collaborators.c_first_last_name_placeholder') }}"
                            maxlength="100" value="{{ old('first_last_name') }}" required>
                        @error('first_last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- Second last name --}}
                <div class="col-12 col-md-4">
                    <label for="second_last_name" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_second_last_name') }}
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                        <input type="text" name="second_last_name" class="form-control @error('second_last_name') is-invalid @enderror"
                            placeholder="{{ trans('procentro::collaborators.c_second_last_name_placeholder') }}"
                            maxlength="100" value="{{ old('second_last_name') }}">
                        @error('second_last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- EPS --}}
                <div class="col-12 col-md-4">
                    <label for="eps_id" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_eps') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-hospital"></i></span>
                        <select name="eps_id" class="form-select @error('eps_id') is-invalid @enderror" required>
                            <option value="">{{ trans('procentro::collaborators.c_select_option') }}</option>
                            @foreach ($eps_list as $eps)
                                <option value="{{ $eps->id }}" {{ old('eps_id') == $eps->id ? 'selected' : '' }}>{{ $eps->name }}</option>
                            @endforeach
                        </select>
                        @error('eps_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- Population group --}}
                <div class="col-12 col-md-4">
                    <label for="population_group_id" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_population_group') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-users"></i></span>
                        <select name="population_group_id" class="form-select @error('population_group_id') is-invalid @enderror" required>
                            <option value="">{{ trans('procentro::collaborators.c_select_option') }}</option>
                            @foreach ($population_groups as $pg)
                                <option value="{{ $pg->id }}" {{ old('population_group_id') == $pg->id ? 'selected' : '' }}>{{ $pg->name }}</option>
                            @endforeach
                        </select>
                        @error('population_group_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- Pension entity --}}
                <div class="col-12 col-md-4">
                    <label for="pension_entity_id" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_pension_entity') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-building"></i></span>
                        <select name="pension_entity_id" class="form-select @error('pension_entity_id') is-invalid @enderror" required>
                            <option value="">{{ trans('procentro::collaborators.c_select_option') }}</option>
                            @foreach ($pension_entities as $pe)
                                <option value="{{ $pe->id }}" {{ old('pension_entity_id') == $pe->id ? 'selected' : '' }}>{{ $pe->name }}</option>
                            @endforeach
                        </select>
                        @error('pension_entity_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section: Collaborator data ── --}}
            <div class="row mb-1">
                <div class="col-12">
                    <p class="text-success fw-bold mb-2 border-bottom border-success pb-1">
                        <i class="fas fa-user-tag me-1"></i>{{ trans('procentro::collaborators.c_collaborator_data') }}
                    </p>
                </div>
            </div>

            <div class="row g-3 mb-4">
                {{-- Type --}}
                <div class="col-12 col-md-6">
                    <label for="type" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_type') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-briefcase"></i></span>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">{{ trans('procentro::collaborators.c_select_option') }}</option>
                            <option value="Trabajador" {{ old('type') == 'Trabajador' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_type_worker') }}</option>
                            <option value="Pasante" {{ old('type') == 'Pasante' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_type_intern') }}</option>
                            <option value="Apoyo" {{ old('type') == 'Apoyo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_type_support') }}</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- Status --}}
                <div class="col-12 col-md-6">
                    <label for="status" class="form-label fw-semibold">
                        {{ trans('procentro::collaborators.c_status') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-toggle-on"></i></span>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Activo" {{ old('status', 'Activo') == 'Activo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_status_active') }}</option>
                            <option value="Inactivo" {{ old('status') == 'Inactivo' ? 'selected' : '' }}>{{ trans('procentro::collaborators.c_status_inactive') }}</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

        @endif

    @endif
</div>
