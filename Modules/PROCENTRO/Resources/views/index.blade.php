@extends('procentro::layouts.master')

@push('breadcrumbs')
    <li class="breadcrumb-item active">{{ trans('procentro::public.homepage') }}</li>
@endpush

@section('content')
    {{-- Qué es PROCENTRO --}}
    <div class="card card-success card-outline mb-4">
        <div class="card-body" style="background: linear-gradient(135deg, #1a7a2e 0%, #28a745 100%); border-radius: .25rem; min-height: 220px; position:relative; overflow:hidden;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge badge-light text-dark mb-2">
                        <i class="fas fa-seedling mr-1"></i>
                        {{ trans('procentro::public.location') }}
                    </span>
                    <h1 class="display-4 font-weight-bold text-white mb-2" style="font-size:2.5rem; line-height:1.1">
                        {{ trans('procentro::public.module_name') }}
                        <small class="d-block" style="font-size:1.1rem; font-weight:400; opacity:.9">
                            {{ trans('procentro::public.module_function') }}
                        </small>
                    </h1>
                    <p class="text-white mb-3" style="opacity:.9; max-width:560px">
                        {{ trans('procentro::public.module_description') }}
                    </p>
                    <div class="d-flex flex-wrap" style="gap:.5rem">
                        @guest
                            <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="btn btn-light btn-sm">
                                <i class="fas fa-sign-in-alt mr-1"></i> {{ trans('procentro::public.log_in') }}
                            </a>
                        @endguest
                        <a href="#que-es" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-info-circle mr-1"></i> {{ trans('procentro::public.learn_more') }}
                        </a>
                    </div>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <img src="{{ asset('modules/PROCENTRO/images/app_logo_white.svg') }}" alt="{{ trans('procentro::public.module_name') }}" style="max-height:150px; opacity:.85">
                </div>
            </div>
        </div>

        {{-- Contadores rápidos --}}
        <div class="card-footer p-0">
            <div class="row text-center">
                <div class="col-4 border-right py-3">
                    <div class="text-success font-weight-bold" style="font-size:1.6rem">5</div>
                    <div class="text-muted small">{{ trans('procentro::public.production_areas') }}</div>
                </div>
                <div class="col-4 border-right py-3">
                    <div class="text-success font-weight-bold" style="font-size:1.6rem">20+</div>
                    <div class="text-muted small">{{ trans('procentro::public.productive_units') }}</div>
                </div>
                <div class="col-4 py-3">
                    <div class="text-success font-weight-bold" style="font-size:1.6rem">100%</div>
                    <div class="text-muted small">{{ trans('procentro::public.practical_training') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Qué es la Producción de Centro --}}
    <div id="que-es" class="row mb-4">
        <div class="col-12">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-2"></i>¿{{ trans('procentro::public.whats_production') }}?
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <blockquote class="blockquote border-left border-success pl-3">
                                <p class="mb-0 text-muted">
                                    {!! trans('procentro::public.whats_production_response') !!}
                                </p>
                                <footer class="blockquote-footer mt-1">
                                    {{ trans('procentro::public.glossary') }} <cite title="SENA">SENA · sena.edu.co</cite>
                                </footer>
                            </blockquote>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-success mb-0">
                                <span class="info-box-icon"><i class="fas fa-recycle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">{{ trans('procentro::public.cycle') }}</span>
                                    <span class="info-box-number" style="font-size:.85rem; font-weight:400">
                                        {{ trans('procentro::public.cycle_description') }}.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- QUÉ HACE EL MÓDULO --}}
    <div class="row mb-4">
        <div class="col-12 mb-3">
            <h5 class="text-success border-bottom pb-2">
                <i class="fas fa-cogs mr-2"></i>{{ trans('procentro::public.management_question') }}
            </h5>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-database"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">{{ trans('procentro::public.production_record') }}</span>
                    <span class="info-box-number" style="font-size:.8rem; font-weight:400; line-height:1.4">
                        {{ trans('procentro::public.production_record_description') }}.
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-olive elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">{{ trans('procentro::public.goal_tracking') }}</span>
                    <span class="info-box-number" style="font-size:.8rem; font-weight:400; line-height:1.4">
                        {{ trans('procentro::public.goal_tracking_description') }}.
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-store"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">{{ trans('procentro::public.point_sale') }}</span>
                    <span class="info-box-number" style="font-size:.8rem; font-weight:400; line-height:1.4">
                        {{ trans('procentro::public.point_sale_description') }}.
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-file-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">{{ trans('procentro::public.reports') }}</span>
                    <span class="info-box-number" style="font-size:.8rem; font-weight:400; line-height:1.4">
                        {{ trans('procentro::public.reports_description') }}.
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- ÁREAS DE PRODUCCIÓN --}}
    <div class="row mb-4">
        <div class="col-12 mb-3">
            <h5 class="text-success border-bottom pb-2">
                <i class="fas fa-th-large mr-2"></i>{{ trans('procentro::public.production_areas') }}
            </h5>
            <p class="text-muted small">
                {{ trans('procentro::public.production_areas_description') }}.
            </p>
        </div>

        {{-- Pecuaria --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card card-success card-outline h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-horse mr-2 text-success"></i>{{ trans('procentro::public.livestock_area') }}
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-success">6 {{ trans('procentro::public.units') }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.livestock_area_1') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.livestock_area_2') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.livestock_area_3') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.livestock_area_4') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.livestock_area_5') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Agrícola --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card card-success card-outline h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-leaf mr-2 text-success"></i>{{ trans('procentro::public.agricultural_area') }}
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-success">6 {{ trans('procentro::public.units') }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agricultural_area_1') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agricultural_area_2') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agricultural_area_3') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agricultural_area_4') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-success mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agricultural_area_5') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Agroindustrial --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card card-warning card-outline h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-industry mr-2 text-warning"></i>{{ trans('procentro::public.agroindustrial_area') }}
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-warning">7 {{ trans('procentro::public.units') }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-warning mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agroindustrial_area_1') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-warning mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agroindustrial_area_2') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-warning mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agroindustrial_area_3') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-warning mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agroindustrial_area_4') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-warning mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.agroindustrial_area_5') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Servicios Tecnológicos --}}
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="card card-info card-outline h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-flask mr-2 text-info"></i>{{ trans('procentro::public.technological_services') }}
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info">2 {{ trans('procentro::public.units') }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-info mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.technological_services_1') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle text-info mr-2" style="font-size:.5rem"></i>
                            <span class="small">{{ trans('procentro::public.technological_services_2') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Ambiental --}}
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="card card-olive card-outline h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-recycle mr-2 text-olive"></i>{{ trans('procentro::public.environmental_area') }}
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-success" style="background:#6d9938">1 {{ trans('procentro::public.units') }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle mr-2" style="font-size:.5rem;color:#6d9938"></i>
                            <span class="small">{{ trans('procentro::public.environmental_area_1') }}</span>
                        </li>
                        <li class="list-group-item list-group-item-action d-flex align-items-center py-2">
                            <i class="fas fa-circle mr-2" style="font-size:.5rem;color:#6d9938"></i>
                            <span class="small">{{ trans('procentro::public.environmental_area_2') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ORGANIGRAMA --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-sitemap mr-2"></i>{{ trans('procentro::public.structure') }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        {{-- Nivel 1 --}}
                        <div class="col-12 mb-3">
                            <span class="badge badge-success p-2" style="font-size:.85rem">
                                <i class="fas fa-building mr-1"></i> {{ trans('procentro::public.structure_1') }}
                            </span>
                        </div>
                        {{-- Separador --}}
                        <div class="col-12 mb-3">
                            <div class="d-flex justify-content-center align-items-center" style="gap:1rem; flex-wrap:wrap">
                                <div class="text-center">
                                    <div class="border border-success rounded p-2 bg-light small" style="min-width:160px">
                                        <i class="fas fa-chalkboard-teacher text-success mr-1"></i>
                                        {{ trans('procentro::public.structure_2') }}
                                    </div>
                                </div>
                                <i class="fas fa-plus text-muted"></i>
                                <div class="text-center">
                                    <div class="border border-success rounded p-2 bg-light small" style="min-width:180px">
                                        <i class="fas fa-users-cog text-success mr-1"></i>
                                        {{ trans('procentro::public.structure_3') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Flecha --}}
                        <div class="col-12 mb-3">
                            <i class="fas fa-chevron-down text-success fa-lg"></i>
                        </div>
                        {{-- Centro: Producción de Centro --}}
                        <div class="col-12 mb-3">
                            <span class="badge badge-success p-2 elevation-1" style="font-size:1rem">
                                <i class="fas fa-tractor mr-1"></i> {{ trans('procentro::public.structure_4') }}
                            </span>
                        </div>
                        {{-- Flecha --}}
                        <div class="col-12 mb-3">
                            <i class="fas fa-chevron-down text-success fa-lg"></i>
                        </div>
                        {{-- Nivel 3 --}}
                        <div class="col-12">
                            <div class="d-flex justify-content-center align-items-start" style="gap:1.5rem; flex-wrap:wrap">
                                <div class="text-center">
                                    <div class="border border-success rounded p-2 bg-light small" style="min-width:160px">
                                        <i class="fas fa-home text-success mr-1"></i>
                                        {{ trans('procentro::public.structure_5') }}
                                    </div>
                                    <div class="mt-2">
                                        <i class="fas fa-chevron-down text-secondary fa-md"></i>
                                        <div class="border border-secondary rounded p-2 bg-white small mt-1" style="min-width:150px">
                                            <i class="fas fa-hard-hat text-muted mr-1"></i>
                                            {{ trans('procentro::public.structure_6') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="border border-warning rounded p-2 bg-light small" style="min-width:160px">
                                        <i class="fas fa-store text-warning mr-1"></i>
                                        {{ trans('procentro::public.structure_7') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
