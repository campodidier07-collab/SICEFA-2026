@extends('procentro::layouts.master')

@push('head')
    @livewireStyles()
@endpush


@push('breadcrumbs')
    <li class="breadcrumb-item active">{{ trans('ptventa::mainPage.Breadcrumb_Active_Main') }}</li>
@endpush

@section('content')
    @livewire('procentro::activity.show')
@endsection

@include('procentro::layouts.partials.plugins.sweetalert2') {{-- SweetAlert2 implementation --}}
@push('scripts')
    @livewireScripts()
@endpush
