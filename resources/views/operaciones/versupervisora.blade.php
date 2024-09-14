@extends('layouts.layout')
@section('contenido')
          <br>
          <h1>Detalles de la Supervisora</h1>
          <div class="row">
              <div class="col-md-6">
                  <p><strong>Nombre:</strong> {{ $supervisora->nombre }}</p>
                  <p><strong>Dirección:</strong> {{ $supervisora->direccion }}</p>
                  <p><strong>Teléfono:</strong> {{ $supervisora->telefono }}</p>
                  <p><strong>C.I.:</strong> {{ $supervisora->ci }}</p>
              </div>
              <div class="col-md-6">
                  @if($supervisora->foto)
                      <img src="{{ asset($supervisora->foto) }}" alt="{{ $supervisora->nombre }}" class="img-fluid">
                  @endif
              </div>
          </div>
          <a href="{{ route('supervisoras.index') }}" class="btn btn-secondary">Volver</a>

@endsection     