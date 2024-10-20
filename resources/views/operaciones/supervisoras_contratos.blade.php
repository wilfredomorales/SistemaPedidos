<style>
  
  .text-decoration-underline {
    text-decoration: underline;
}

  
</style>
@extends('layouts.layout')
@section('contenido')
          <div class="card">
          <div class="card-header bg-primary text-white">
              <h3>Asignar Contratos a Supervisora</h3>
          </div>
          <div class="card-body">
              <form action="{{ route('supervisoras.asignarContratos', $supervisora->id) }}" method="POST">
                  @csrf
                  <div class="form-group">
                      <label for="supervisora">Supervisora: <strong>{{ $supervisora->nombre }}</strong></label>
                  </div>
                  <div class="form-group">
                      <label for="contratos">Seleccionar Contratos:</label>
                      <ul class="list-group">
                          @foreach($clientes as $cliente)
                              <li class="list-group-item d-flex justify-content-between align-items-center">
                                  <div>
                                      <input type="checkbox" name="clientes[]" value="{{ $cliente->id }}"
                                      {{ $cliente->idsupervisora === $supervisora->id ? 'checked' : '' }} 
                                      {{ $cliente->idsupervisora && $cliente->idsupervisora !== $supervisora->id ? 'disabled' : '' }}>
                                      
                                      <!-- Si el cliente ya está asignado a otra supervisora, aplicar el subrayado -->
                                      <span class="{{ $cliente->idsupervisora && $cliente->idsupervisora !== $supervisora->id ? 'text-decoration-underline' : '' }}">
                                          {{ $cliente->nombre }}
                                      </span>
                                  </div>
                                  @if($cliente->idsupervisora)
                                      <span class="badge badge-warning">{{ $cliente->supervisora->nombre }}</span>
                                  @endif
                              </li>
                          @endforeach
                      </ul>
                  </div>
                  <button type="submit" class="btn btn-success mt-3">Guardar</button>
              </form>
          </div>
      </div>
@endsection
