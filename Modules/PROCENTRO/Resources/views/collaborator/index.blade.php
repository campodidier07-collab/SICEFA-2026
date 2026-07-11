@extends('procentro::layouts.master')

@push('head')
    @livewireStyles()
@endpush

@push('breadcrumbs')
    <li class="breadcrumb-item active">{{ trans('procentro::collaborators.i_breadcrumb') }}</li>
@endpush

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="d-flex justify-content-end ">
                @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.create'))
                    <a href="{{ route('procentro.'.$current_role.'.collaborator.create') }}" class="btn btn-success btn-sm">
                        <i class="fa-solid fa-plus fa-fade"></i>
                        {{ trans('procentro::collaborators.i_register') }}
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if($collaborators->isNotEmpty())
                <div class="table-responsive px-1">
                    <table class="table table-hover" id="collaborators-table">
                        <thead class="table-dark align-middle">
                            <tr>
                                <th class="text-center"> {{ trans('procentro::collaborators.i_iteration') }} </th>
                                <th> {{ trans('procentro::collaborators.i_full_name') }} </th>
                                <th class="text-center"> {{ trans('procentro::collaborators.i_document') }} </th>
                                <th class="text-center"> {{ trans('procentro::collaborators.i_type') }} </th>
                                <th class="text-center"> {{ trans('procentro::collaborators.i_status') }} </th>
                                <th class="text-center"> {{ trans('procentro::collaborators.i_actions') }} </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($collaborators as $collaborator)
                                <tr>
                                    <td class="align-middle fw-bold text-center">{{ $loop->iteration }}</td>
                                    <td class="align-middle">{{ $collaborator->person->full_name }}</td>
                                    <td class="align-middle text-center">{{ $collaborator->person->identification_type_number }}</td>
                                    <td class="align-middle text-center">
                                        <span class="badge bg-{{ $collaborator->type == 'Trabajador' ? 'primary' : ($collaborator->type == 'Pasante' ? 'info' : 'secondary') }}">
                                            {{ $collaborator->type }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="badge bg-{{ $collaborator->status == 'Activo' ? 'success' : 'danger' }}">
                                            {{ $collaborator->status }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        {{-- Update collaborator button --}}
                                        @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.edit'))
                                            <a href="{{ route('procentro.'.$current_role.'.collaborator.edit', $collaborator) }}" class="text-warning text-decoration-none" title="{{ trans('procentro::collaborators.i_edit') }}">
                                                <i class="fa-solid fa-pen-to-square fs-6"></i>
                                            </a>
                                        @endif
                                        {{-- Delete collaborator button --}}
                                        @if (Auth::user()->havePermission('procentro.'.$current_role.'.collaborator.destroy'))
                                            <a href="#" class="text-danger text-decoration-none ms-2" title="{{ trans('procentro::collaborators.i_delete') }}"
                                            data-bs-toggle="modal" data-bs-target="#modal-delete-collaborator"
                                            data-action="{{ route('procentro.'.$current_role.'.collaborator.destroy', $collaborator) }}"
                                            data-name="{{ $collaborator->person->full_name }}"
                                            data-type="{{ $collaborator->type }}"
                                            data-status="{{ $collaborator->status }}">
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
                <p class="text-center text-muted">{!! trans('procentro::collaborators.i_no_records') !!}.</p>
            @endif
        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div class="modal fade" id="modal-delete-collaborator" tabindex="-1" aria-labelledby="modal-delete-collaborator-label" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-delete-collaborator-label">{{ trans('procentro::collaborators.i_modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form id="form-delete-collaborator" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="text-center"><strong>{{ trans('procentro::collaborators.i_modal_question') }}</strong></p>
                        <ul class="list-unstyled mb-0">
                            <li><strong>{{ trans('procentro::collaborators.i_modal_name') }}:</strong> <span id="modal-delete-collaborator-name"></span></li>
                            <li><strong>{{ trans('procentro::collaborators.i_modal_type') }}:</strong> <span id="modal-delete-collaborator-type"></span></li>
                            <li><strong>{{ trans('procentro::collaborators.i_modal_status') }}:</strong> <span id="modal-delete-collaborator-status"></span></li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">{{ trans('procentro::collaborators.i_modal_btn_cancel') }}</button>
                        <button type="submit" class="btn btn-danger btn-sm">{{ trans('procentro::collaborators.i_modal_btn_delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@include('procentro::layouts.partials.plugins.sweetalert2')
@include('procentro::layouts.partials.plugins.datatables')
@push('scripts')
    @livewireScripts()

    <script>
        $(document).ready(function() {
            // DataTable options
            var dataTableOptions = {
                "order": [],
                "paging": false,
                "columnDefs": [{
                    "targets": [0, 5],
                    "orderable": false
                }],
                drawCallback: function(settings) {
                    var api = this.api();
                    api.column(0, {
                        search: 'applied',
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            };

            // Check current language and add language option
            if ('{{ app()->getLocale() }}' === 'es') {
                dataTableOptions.language = language_datatables;
            }

            // Initialize DataTables
            $('#collaborators-table').DataTable(dataTableOptions);
        });

        /* Load data into modal */
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('modal-delete-collaborator');
            if (!modal) return;

            modal.addEventListener('hide.bs.modal', function () {
                if (document.activeElement) {
                    document.activeElement.blur();
                }
            });

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const action = button.getAttribute('data-action');

                const form = document.getElementById('form-delete-collaborator');
                if (form && action) {
                    form.action = action;
                }

                const nameField = document.getElementById('modal-delete-collaborator-name');
                const typeField = document.getElementById('modal-delete-collaborator-type');
                const statusField = document.getElementById('modal-delete-collaborator-status');

                if (nameField) nameField.textContent = button.getAttribute('data-name') || '';
                if (typeField) typeField.textContent = button.getAttribute('data-type') || '';
                if (statusField) statusField.textContent = button.getAttribute('data-status') || '';
            });
        });
    </script>
@endpush
