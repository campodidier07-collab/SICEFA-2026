<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="row g-3">

            <!-- Productive area -->
            <div class="col-12">
                <label for="sector" class="form-label fw-semibold">
                    {{ trans('procentro::activities.c_pa') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt"></i></span>
                    <select name="sector_id" class="form-select @error('sector_id') is-invalid @enderror" wire:model.live="sector_id" required>
                        <option value="">{{ trans('procentro::activities.c_pa_option_1') }}</option>
                        @foreach ($sectors as $sector)
                            <option value="{{ $sector->id }}" {{ old('sector_id') == $sector->id ? 'selected' : '' }}>{{ $sector->name }}</option>
                        @endforeach
                    </select>
                    @error('sector_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Productive unit -->
            <div class="col-12" wire:loading.class="opacity-50" wire:target="sector_id">
                <label for="productive_unit_id" class="form-label fw-semibold">
                    {{ trans('procentro::activities.c_pu') }} <span class="text-danger">*</span>
                </label>

                <!-- Checkbox: All productive units -->
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="all_productive_units" name="all_productive_units" {{ session('all_productive_units') ? 'checked' : '' }} @if($productive_units->isEmpty()) disabled @endif>
                    <label class="form-check-label text-muted small" for="all_productive_units">
                        <i class="fas fa-layer-group me-1"></i>{{ trans('procentro::activities.c_pu_all') }}
                    </label>
                </div>

                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-network-wired"></i></span>
                    <select name="productive_unit_id[]" id="productive_unit_id" 
                        class="form-select @error('productive_unit_id') is-invalid @enderror" 
                        size="3" multiple wire:model="productive_unit_id" 
                        @if($productive_units->isEmpty()) disabled @endif required>
                        @if($this->sector_id <> null)
                            @if($productive_units->isNotEmpty())
                                @foreach ($productive_units as $productive_unit)
                                    <option value="{{ $productive_unit->id }}">{{ $productive_unit->name }}</option>
                                @endforeach
                            @else
                                <option value="" class="text-danger" disabled>{{ trans('procentro::activities.c_no_productive_units') }}.</option>
                            @endif
                        @else
                            <option value="" class="text-danger" disabled>{{ trans('procentro::activities.c_no_sector') }}.</option>
                        @endif
                    </select>
                    @error('productive_unit_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>{!! trans('procentro::activities.c_pu_select_multiple') !!}.
                </small>
            </div>

        </div>
    </div>

    <!-- Description -->
    <div class="col-12 col-md-6">
        <label for="description" class="form-label fw-semibold">
            {{ trans('procentro::activities.c_description') }} <span class="text-danger">*</span>
        </label>
        <textarea name="description" wire:model.defer="description" class="form-control @error('description') is-invalid @enderror" placeholder="{{ trans('procentro::activities.c_description_placeholder') }}…" maxlength="300" rows="5" required>{{ $description }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">
            <span id="desc-count">0</span>/300 {{ trans('procentro::activities.c_characters') }}
        </small>
    </div>

</div>