@extends('evs::layouts.master')

@section('title','Tarjetón de votación')

@section('breadcrumb')
<li class="breadcrumb-item active">
  <a href="{{ route('cefa.evs.voto.votar') }}">
    <i class="fas fa-vote-yea"></i> Votar
  </a>
</li>
<li class="breadcrumb-item active">
  <a href="{{ route('cefa.evs.voto.tarjeton') }}">
    <i class="fas fa-th-large"></i> Tarjetón
  </a>
</li>
@endsection

@section('content')
<div class="content">
  <div class="container-fluid">

    {{-- 🔹 DATOS DEL VOTANTE --}}
    <div class="d-flex justify-content-start mb-3">
      <div class="p-3 bg-info text-dark rounded shadow-sm">
        <b>Votante:</b> 
        {{ $people[0]->first_name ?? '-' }}
        {{ $people[0]->first_last_name ?? '-' }}
        {{ $people[0]->second_last_name ?? '-' }}
      </div>
    </div>

    @php
      // 🔥 OBTENER ELECCIÓN AUTORIZADA
      $authorized = $people[0]->authorizeds[0] ?? null;

      $authorizedElection = collect($dataelecciones)->first(function($e) use ($authorized){
          return $authorized && $authorized->election_id == $e->id;
      });
    @endphp

    @if($authorizedElection)

    {!! Form::open(['url' => route('cefa.evs.voto.votar.registrar')]) !!}
    
    {{-- 🔥 IDS CORRECTOS --}}
    {!! Form::hidden('election_id', $authorizedElection->id) !!}
    {!! Form::hidden('authorized_id', $authorized->id ?? '') !!}

    <p class="h3 text-center mb-4">
      Candidatos a {{ $authorizedElection->name }}
    </p>   

    <div class="row justify-content-center">

      {{-- 🔹 CANDIDATOS --}}
      @foreach($authorizedElection->candidates ?? [] as $candidate)
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 d-flex mb-4">

        <div class="card w-100 shadow h-100 text-center card-purple card-outline">

          <div class="card-body">

            {{-- FOTO --}}
            <img class="img-fluid rounded mb-3"
                 src="{{ asset($candidate->avatar ?? 'modules/evs/images/default.png') }}"
                 style="width: 100%; max-height: 200px; object-fit: contain; background:#fff; padding:5px;">

            {{-- NOMBRE --}}
            <h5 class="fw-bold text-dark">
              {{ $candidate->person->first_name ?? '-' }}
              {{ $candidate->person->first_last_name ?? '-' }}
              {{ $candidate->person->second_last_name ?? '-' }}
            </h5>

            {{-- PROGRAMA --}}
            <p class="text-muted small">
              {{ optional(optional(optional($candidate->person->apprentices[0] ?? null)->course)->program)->program_type ?? '-' }}
              {{ isset($candidate->person->apprentices[0]) ? 'en '.$candidate->person->apprentices[0]->course->program->name : '' }}
              {{ isset($candidate->person->apprentices[0]) ? ' - '.$candidate->person->apprentices[0]->course->code : '' }}
            </p>

          </div>

          {{-- FOOTER --}}
          <div class="card-footer bg-light text-center">
            <p class="h4 text-muted">{{ $candidate->number ?? '-' }}</p>

            {{ Form::button('SELECCIONAR', [
                'class' => 'btn btn-outline-info font-weight-bold',
                'type' => 'submit',
                'name' =>'candidate_id',
                'value' => $candidate->id ?? 0
            ]) }}
          </div>

        </div>
      </div>
      @endforeach


      {{-- 🔹 VOTO EN BLANCO --}}
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 d-flex mb-4">
        <div class="card w-100 shadow h-100 text-center card-purple card-outline">

          <div class="card-body">
            <img class="img-fluid rounded mb-3"
                 src="{{ asset('modules/evs/images/blanco1.png') }}"
                 style="width: 100%; max-height: 200px; object-fit: contain; background:#fff; padding:5px;">

            <h5 class="fw-bold text-dark">Voto en Blanco</h5>
            <p class="text-muted small">-</p>
          </div>

          <div class="card-footer bg-light text-center">
            <p class="h4 text-muted">-</p>

            {{ Form::button('SELECCIONAR', [
                'class' => 'btn btn-outline-info font-weight-bold',
                'type' => 'submit',
                'name' =>'candidate_id',
                'value' => 0
            ]) }}
          </div>

        </div>
      </div>

    </div>

    {!! Form::close() !!}

    @else

    {{-- ❌ SI NO TIENE AUTORIZACIÓN --}}
    <div class="text-center mt-5">
      <div class="alert alert-danger shadow">
        <h4><i class="fas fa-exclamation-triangle"></i> No tienes una elección autorizada</h4>
        <p>Contacta con el administrador del sistema.</p>
      </div>
    </div>

    @endif

  </div>
</div>
@stop