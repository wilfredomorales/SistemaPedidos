@extends('layouts.layout2')

@section('css')
<style>
  .supervisora-home {
    padding-top: 0.75rem;
  }

  .supervisora-home-header {
    margin-bottom: 1.25rem;
  }

  .supervisora-home-eyebrow {
    margin-bottom: 0.35rem;
    color: #64788b;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.09em;
    text-transform: uppercase;
  }

  .supervisora-home-title {
    margin: 0;
    color: #263445;
    font-size: 1.6rem;
    font-weight: 600;
  }

  .supervisora-home-subtitle {
    margin: 0.4rem 0 0;
    color: #718091;
  }

  .supervisora-calendar-card,
  .supervisora-welcome-card,
  .supervisora-links-card {
    border: 1px solid #e8edf2;
    border-radius: 0.55rem;
    box-shadow: 0 3px 12px rgba(31, 45, 61, 0.05);
  }

  .supervisora-calendar-card .card-header,
  .supervisora-links-card .card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.15rem;
    border-bottom: 1px solid #edf1f4;
    background: #fff;
  }

  .supervisora-calendar-card .card-title,
  .supervisora-links-card .card-title {
    margin: 0;
    color: #344253;
    font-size: 1rem;
    font-weight: 600;
  }

  .supervisora-calendar-card .card-title i {
    margin-right: 0.45rem;
    color: #537b9a;
  }

  .supervisora-calendar-month {
    color: #53677b;
    font-size: 0.9rem;
    font-weight: 600;
  }

  .supervisora-calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
  }

  .supervisora-calendar-weekday {
    padding: 0.65rem 0.2rem;
    color: #7d8b98;
    font-size: 0.75rem;
    font-weight: 600;
    text-align: center;
  }

  .supervisora-calendar-day {
    display: flex;
    min-height: 3.8rem;
    align-items: flex-start;
    justify-content: center;
    padding: 0.45rem 0.2rem;
    border-top: 1px solid #f0f3f6;
    color: #425466;
    font-size: 0.85rem;
    text-decoration: none;
  }

  .supervisora-calendar-day span {
    display: inline-flex;
    width: 1.9rem;
    height: 1.9rem;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
  }

  .supervisora-calendar-day.is-outside {
    color: #b7c0c9;
  }

  .supervisora-calendar-day.is-today span {
    background: #3b6f93;
    color: #fff;
    font-weight: 700;
  }

  .supervisora-welcome-card {
    margin-bottom: 1rem;
    background: #f6f8fa;
  }

  .supervisora-welcome-card .card-body {
    padding: 1.25rem;
  }

  .supervisora-welcome-icon {
    display: inline-flex;
    width: 2.5rem;
    height: 2.5rem;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.85rem;
    border-radius: 0.65rem;
    background: #e8eff4;
    color: #537b9a;
  }

  .supervisora-welcome-card h2 {
    margin-bottom: 0.4rem;
    color: #344253;
    font-size: 1.15rem;
    font-weight: 600;
  }

  .supervisora-welcome-card p {
    margin-bottom: 0;
    color: #718091;
    line-height: 1.5;
  }

  .supervisora-links-card .card-body {
    padding: 0.55rem 1rem;
  }

  .supervisora-quick-link {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 0.85rem 0.2rem;
    color: #344253;
    text-decoration: none;
  }

  .supervisora-quick-link + .supervisora-quick-link {
    border-top: 1px solid #edf1f4;
  }

  .supervisora-quick-link:hover,
  .supervisora-quick-link:focus {
    color: #315f80;
    text-decoration: none;
  }

  .supervisora-quick-link-icon {
    display: inline-flex;
    width: 2.35rem;
    height: 2.35rem;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    border-radius: 0.55rem;
    background: #f0f4f7;
    color: #537b9a;
  }

  .supervisora-quick-link-text {
    min-width: 0;
    flex: 1;
  }

  .supervisora-quick-link-text strong,
  .supervisora-quick-link-text small {
    display: block;
  }

  .supervisora-quick-link-text strong {
    font-size: 0.88rem;
    font-weight: 600;
  }

  .supervisora-quick-link-text small {
    margin-top: 0.15rem;
    color: #8492a0;
    font-size: 0.76rem;
  }

  @media (max-width: 575.98px) {
    .supervisora-home-title {
      font-size: 1.35rem;
    }

    .supervisora-calendar-day {
      min-height: 3rem;
      padding-top: 0.35rem;
      font-size: 0.8rem;
    }

    .supervisora-calendar-day span {
      width: 1.7rem;
      height: 1.7rem;
    }
  }
</style>
@endsection

@section('contenido')
@php
  $calendarToday = \Carbon\Carbon::today();
  $calendarStart = $calendarToday->copy()->startOfMonth()->startOfWeek(\Carbon\Carbon::MONDAY);
  $calendarMonthNames = [
    'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
    'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre',
  ];
  $calendarMonthLabel = ucfirst($calendarMonthNames[$calendarToday->month - 1]) . ' ' . $calendarToday->year;
  $supervisoraHomeName = auth()->user() ? auth()->user()->name : 'Supervisora';
@endphp

<div class="supervisora-home">
  <header class="supervisora-home-header">
    <p class="supervisora-home-eyebrow">Inicio</p>
    <h1 class="supervisora-home-title">Panel de supervisión</h1>
    <p class="supervisora-home-subtitle">
      {{ $calendarToday->day }} de {{ $calendarMonthNames[$calendarToday->month - 1] }} de {{ $calendarToday->year }}
      <span class="mx-1">·</span>
      Consulta tus pedidos y el calendario del mes.
    </p>
  </header>

  <div class="row">
    <div class="col-lg-8 mb-3">
      <section class="card supervisora-calendar-card mb-0" aria-labelledby="supervisora-calendar-title">
        <div class="card-header">
          <h2 class="card-title" id="supervisora-calendar-title">
            <i class="far fa-calendar-alt" aria-hidden="true"></i>
            Calendario
          </h2>
          <span class="supervisora-calendar-month">{{ $calendarMonthLabel }}</span>
        </div>
        <div class="card-body p-2 p-sm-3">
          <div class="supervisora-calendar-grid" role="grid" aria-label="Calendario de {{ $calendarMonthLabel }}">
            @foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $weekday)
              <span class="supervisora-calendar-weekday" role="columnheader">{{ $weekday }}</span>
            @endforeach

            @for ($dayOffset = 0; $dayOffset < 42; $dayOffset++)
              @php($calendarDate = $calendarStart->copy()->addDays($dayOffset))
              <time
                class="supervisora-calendar-day {{ $calendarDate->month !== $calendarToday->month ? 'is-outside' : '' }} {{ $calendarDate->isToday() ? 'is-today' : '' }}"
                datetime="{{ $calendarDate->toDateString() }}"
                @if ($calendarDate->isToday()) aria-current="date" @endif
                role="gridcell"
              ><span>{{ $calendarDate->day }}</span></time>
            @endfor
          </div>
        </div>
      </section>
    </div>

    <div class="col-lg-4 mb-3">
      <section class="card supervisora-welcome-card" aria-label="Bienvenida">
        <div class="card-body">
          <span class="supervisora-welcome-icon" aria-hidden="true"><i class="fas fa-handshake"></i></span>
          <h2>Hola, {{ $supervisoraHomeName }}</h2>
          <p>Este es tu espacio para consultar pedidos y mantener a mano las herramientas de supervisión.</p>
        </div>
      </section>

      <section class="card supervisora-links-card" aria-labelledby="supervisora-links-title">
        <div class="card-header">
          <h2 class="card-title" id="supervisora-links-title">Accesos rápidos</h2>
        </div>
        <div class="card-body">
          <a class="supervisora-quick-link" href="{{ route('supervisora.pedidos.index') }}">
            <span class="supervisora-quick-link-icon" aria-hidden="true"><i class="fas fa-box-open"></i></span>
            <span class="supervisora-quick-link-text">
              <strong>Pedido de material</strong>
              <small>Consultar pedidos asignados</small>
            </span>
            <i class="fas fa-chevron-right text-muted" aria-hidden="true"></i>
          </a>
          <a class="supervisora-quick-link" href="{{ route('supervisora.reportepedidos') }}">
            <span class="supervisora-quick-link-icon" aria-hidden="true"><i class="fas fa-file-alt"></i></span>
            <span class="supervisora-quick-link-text">
              <strong>Reporte de pedidos</strong>
              <small>Revisar el historial de pedidos</small>
            </span>
            <i class="fas fa-chevron-right text-muted" aria-hidden="true"></i>
          </a>
        </div>
      </section>
    </div>
  </div>
</div>
@endsection
