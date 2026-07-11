<div>
    <div class="card">
        <div class="card-header d-flex">
            {{-- Productive area selector --}}
            <label class="col-form-label col-form-label-sm me-2">
                {{ trans('procentro::activities.i_productive_area') }}:
            </label>
            <select class="form-select form-select-sm me-3" style="width: auto;" wire:model.live="sector_id">
                <option value="">{{ trans('procentro::activities.i_select_area') }}</option>
                @foreach ($sectors as $sector)
                    <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                @endforeach
            </select>
            {{-- Productive unit selector --}}
            <label class="col-form-label col-form-label-sm me-2">
                {{ trans('procentro::activities.i_productive_unit') }}:
            </label>
            <select class="form-select form-select-sm" style="width: auto;" wire:model.live="productive_unit_id" {{ empty($sector_id) ? 'disabled' : '' }} wire:loading.attr="disabled" wire:target="sector_id">
                <option value="">{{ trans('procentro::activities.i_select_pu') }}</option>
                @if($productive_units <> null)
                    @foreach ($productive_units as $productive_unit)
                        <option value="{{ $productive_unit->id }}">{{ $productive_unit->name }}</option>
                    @endforeach
                @endif
            </select>
            {{-- Activity registration form button --}}
            @if (Auth::user()->havePermission('procentro.'.$current_role_livewire.'.activity.create'))
                <a href="{{ route('procentro.'.$current_role_livewire.'.activity.create') }}" class="btn btn-sm btn-success ms-auto">
                    <i class="fa-solid fa-plus fa-fade"></i>
                    {{ trans('procentro::activities.i_register') }}
                </a>
            @endif
        </div>
        <div class="card-body" wire:loading.class="opacity-50" wire:target="sector_id, productive_unit_id">
            @if($this->sector_id <> null)
                @if ($this->productive_unit_id <> null)
                    @if ($activities->isNotEmpty())
                        {{-- Table of recorded activities --}}
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark align-middle">
                                    <tr>
                                        <th class="text-center"> {{ trans('procentro::activities.i_iteration') }} </th>
                                        <th> {{ trans('procentro::activities.i_activity') }} </th>
                                        <th> {{ trans('procentro::activities.i_description') }} </th>
                                        <th class="text-center"> {{ trans('procentro::activities.i_period') }} </th>
                                        <th class="text-center"> {{ trans('procentro::activities.i_actions') }} </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activities as $activity)
                                        <tr>
                                            <td class="align-middle fw-bold text-center">{{ $loop->iteration }}</td>
                                            <td class="align-middle">{{ $activity->name }}</td>
                                            <td class="align-middle">{{ $activity->description }}</th>
                                            <td class="align-middle text-center">{{ $activity->period }}</td>
                                            <td class="align-middle text-center">
                                                {{-- Update activity button --}}
                                                @if (Auth::user()->havePermission('procentro.'.$current_role_livewire.'.activity.edit'))
                                                    <a href="{{ route('procentro.'.$current_role_livewire.'.activity.edit', $activity) }}" class="text-warning text-decoration-none" title="{{ trans('procentro::activities.i_edit') }}">
                                                        <i class="fa-solid fa-pen-to-square fs-6"></i>
                                                    </a>
                                                @endif
                                                {{-- Delete activity button --}}
                                                @if (Auth::user()->havePermission('procentro.'.$current_role_livewire.'.activity.destroy'))
                                                    <a href="#" class="text-danger text-decoration-none ms-2" title="{{ trans('procentro::activities.i_delete') }}"
                                                    data-bs-toggle="modal" data-bs-target="#modal-delete-activity"
                                                    data-action="{{ route('procentro.'.$current_role_livewire.'.activity.destroy', $activity) }}"
                                                    data-name="{{ $activity->name }}"
                                                    data-period="{{ $activity->period }}"
                                                    data-description="{{ $activity->description }}"
                                                    data-productive-unit="{{ $activity->productive_unit->name }} ({{ $activity->productive_unit->sector->name }})">
                                                        <i class="fa-solid fa-trash fs-6"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p>{!! trans('procentro::activities.i_no_records') !!}.</p>
                    @endif
                @else
                    <p>{!! trans('procentro::activities.i_no_productive_unit') !!}.</p>
                @endif
            @else
                <p>{!! trans('procentro::activities.i_no_area') !!}.</p>
            @endif
        </div>
    </div>

    <!-- Delete confirmation modal -->
    <div class="modal fade" id="modal-delete-activity" tabindex="-1" aria-labelledby="modal-delete-activity-label" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-delete-activity-label">{{ trans('procentro::activities.i_modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form id="form-delete-activity" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p id="modal-delete-activity-text" class="text-center"><strong>{{ trans('procentro::activities.i_modal_question') }}</strong></p>
                        <ul class="list-unstyled mb-0" id="modal-delete-activity-data">
                            <li><strong>{{ trans('procentro::activities.i_modal_activity') }}:</strong> <span id="modal-delete-activity-name"></span></li>
                            <li><strong>{{ trans('procentro::activities.i_modal_period') }}:</strong> <span id="modal-delete-activity-period"></span></li>
                            <li><strong>{{ trans('procentro::activities.i_modal_description') }}:</strong> <span id="modal-delete-activity-description"></span></li>
                            <li><strong>{{ trans('procentro::activities.i_modal_pu') }}:</strong> <span id="modal-delete-activity-productive-unit"></span></li>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">{{ trans('procentro::activities.i_modal_btn_cancel') }}</button>
                        <button type="submit" class="btn btn-danger btn-sm">{{ trans('procentro::activities.i_modal_btn_delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        /* Load data into modal */
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('modal-delete-activity');
            if (!modal) return;

            modal.addEventListener('hide.bs.modal', function () {
                if (document.activeElement) {
                    document.activeElement.blur();
                }
            });

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const action = button.getAttribute('data-action');
                const name = button.getAttribute('data-name');

                const form = document.getElementById('form-delete-activity');

                if (form && action) {
                    form.action = action;
                }

                const nameField = document.getElementById('modal-delete-activity-name');
                const periodField = document.getElementById('modal-delete-activity-period');
                const descriptionField = document.getElementById('modal-delete-activity-description');
                const productiveUnitField = document.getElementById('modal-delete-activity-productive-unit');

                if (nameField) nameField.textContent = name || '';
                if (periodField) periodField.textContent = button.getAttribute('data-period') || '';
                if (descriptionField) descriptionField.textContent = button.getAttribute('data-description') || '';
                if (productiveUnitField) productiveUnitField.textContent = button.getAttribute('data-productive-unit') || '';
            });
        });
    </script>
@endpush
