@extends('evs::layouts.master')

@section('title','Resultados de votación')

@section('breadcrumb')
<li class="breadcrumb-item active">
  <a href="{{ route('cefa.evs.voto.resultados') }}">
    <i class="fas fa-chart-bar"></i> {{ __('Voting results') }}
  </a>
</li>
@endsection

@section('content')
<div class="content">
  <div class="container-fluid">

    <!-- 🔥 AUTO REFRESH -->
    <meta http-equiv="refresh" content="30">

    @php
      use Carbon\Carbon;

      // ✅ FILTRAR SOLO ELECCIONES FINALIZADAS
      $finishedElections = collect($dataelecciones)
          ->filter(function($e){
              return Carbon::parse($e->end_date)->lt(now());
          })
          ->sortByDesc('end_date'); // 🔥 ordenadas de más reciente a más antigua
    @endphp

    <div class="row">
      <div class="col-md-12">
        <div class="timeline">

          <div class="time-label">
            <span class="bg-purple">Elecciones finalizadas</span>
          </div>

          @forelse($finishedElections as $election)
          <div>
            <i class="fas fa-calendar-alt bg-red"></i>

            <div class="timeline-item shadow-sm">

              <!-- 🔹 FECHA -->
              <span class="time text-red">
                <i class="fas fa-clock"></i>
                {{ $election->start_date }} → {{ $election->end_date }}
              </span>

              <!-- 🔹 NOMBRE -->
              <h3 class="timeline-header text-primary fw-bold">
                {{ $election->name }}
              </h3>

              <div class="timeline-body row">

                <!-- 🔹 GRÁFICA -->
                <div class="col-md-7">
                  <div class="card shadow-sm">
                    <div class="card-header">
                      <b>Resultados</b>
                    </div>
                    <div class="card-body">
                      <canvas id="barChart{{ $election->id }}" style="height:250px;"></canvas>
                    </div>
                  </div>
                </div>

                <!-- 🔹 GANADOR -->
                <div class="col-md-5">
                  <div class="card border-success shadow-sm">
                    <div class="card-header bg-success text-white">
                      🏆 Candidato ganador
                    </div>
                    <div class="card-body">

                      @php
                        $winner = $election->candidates->sortByDesc(fn($c)=>count($c->votes))->first();
                        $votes = $winner ? count($winner->votes) : 0;
                      @endphp

                      @if($winner && $votes > 0)

                        <div class="text-center">
                          <img src="{{ asset($winner->avatar) }}" 
                               class="img-circle mb-2" 
                               style="width:100px; height:100px; object-fit:cover;">
                        </div>

                        <h5 class="text-center">
                          {{ $winner->person->first_name }}
                          {{ $winner->person->first_last_name }}
                        </h5>

                        <p class="text-center"><b>Votos:</b> {{ $votes }}</p>

                        <!-- 🔥 DATOS QUE PEDISTE -->
                        <p class="text-center small">
                          <i class="far fa-envelope"></i>
                          {{ $winner->person->personal_email ?? 'Sin correo' }}
                        </p>

                        <p class="text-center small">
                          <i class="fas fa-phone"></i>
                          {{ $winner->person->telephone1 ?? 'Sin celular' }}
                        </p>

                        <p class="text-center small">
                          <i class="fas fa-id-card"></i>
                          {{ $winner->person->document_number ?? 'Sin cédula' }}
                        </p>

                        <p class="text-center text-muted small">
                          <i class="fas fa-graduation-cap"></i>
                          {{ $winner->person->apprentices[0]->course->program->name ?? 'Sin programa' }}
                        </p>

                      @else
                        <p class="text-muted text-center">No hay ganador</p>
                      @endif

                    </div>
                  </div>
                </div>

                <!-- 🔹 CANDIDATOS -->
                <div class="col-md-12 mt-3">
                  <div class="card shadow-sm">
                    <div class="card-header">
                      Candidatos
                    </div>

                    <div class="card-body">
                      <div class="row justify-content-center">

                        @foreach($election->candidates as $candidate)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 d-flex mb-3">

                          <div class="card w-100 text-center shadow-sm">

                            <div class="card-body">

                              <img src="{{ asset($candidate->avatar) }}" 
                                   class="img-circle mb-2"
                                   style="width:90px; height:90px; object-fit:cover;">

                              <h6 class="fw-bold">
                                {{ $candidate->person->first_name }}
                                {{ $candidate->person->first_last_name }}
                              </h6>

                              <p class="small text-muted mb-1">
                                {{ $candidate->person->apprentices[0]->course->program->name ?? 'Sin programa' }}
                              </p>

                              <p class="text-success mb-0">
                                {{ count($candidate->votes) }} votos
                              </p>

                            </div>

                            <div class="card-footer">
                              Número: {{ $candidate->number }}
                            </div>

                          </div>
                        </div>
                        @endforeach

                      </div>
                    </div>

                  </div>
                </div>

              </div>
            </div>
          </div>

          @empty
          <div class="text-center p-4">
            <h5 class="text-muted">No hay elecciones finalizadas</h5>
          </div>
          @endforelse

          <div><i class="fas fa-clock bg-gray"></i></div>

        </div>
      </div>
    </div>

  </div>
</div>

<!-- 🔥 CHART -->
<script src="{{ asset('AdminLTE/plugins/chart.js/Chart.min.js') }}"></script>

<script>
$(function(){

@foreach($finishedElections as $election)
var ctx = document.getElementById('barChart{{ $election->id }}').getContext('2d');

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: [
      @foreach($election->candidates as $c)
        '{{ $c->person->first_name }}',
      @endforeach
      'Blanco'
    ],
    datasets: [{
      label: 'Votos',
      backgroundColor: 'rgba(60,141,188,0.9)',
      data: [
        @foreach($election->candidates as $c)
          {{ count($c->votes) }},
        @endforeach
        {{ $election->votes_count ?? 0 }}
      ]
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      yAxes: [{
        ticks: { beginAtZero: true }
      }]
    }
  }
});
@endforeach

});
</script>

@stop