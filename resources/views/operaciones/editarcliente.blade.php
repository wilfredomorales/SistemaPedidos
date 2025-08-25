@extends('layouts.layout')
@section('contenido')
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            
            <div class="card">
              <div class="container mt-5">
                  <h2>Editar Cliente</h2>
                  <form action="{{ route('operaciones.clientes.update', $cliente->id) }}" method="POST" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')
                      <div class="form-group">
                          <label for="nombreCliente">Nombre Contrato</label>
                          <input type="text" class="form-control" id="nombreCliente" name="nombre" value="{{ $cliente->nombre }}" required>
                      </div>
                      <div class="form-group">
                          <label for="direccionCliente">Dirección</label>
                          <input type="text" class="form-control" id="direccionCliente" name="direccion" value="{{ $cliente->direccion }}" required>
                      </div>
                      <div class="form-group">
                          <label for="telefonoCliente">Teléfono</label>
                          <input type="text" class="form-control" id="telefonoCliente" name="telefono" value="{{ $cliente->telefono }}" required>
                      </div>
                      <div class="form-group">
                          <label for="nitCliente">NIT</label>
                          <input type="text" class="form-control" id="nitCliente" name="nit" value="{{ $cliente->nit }}" required>
                      </div>
                      <div class="form-group">
                          <label for="responsableCliente">Responsable</label>
                          <input type="text" class="form-control" id="responsableCliente" name="responsable" value="{{ $cliente->responsable }}" required>
                      </div>
                      <div class="form-group">
                          <label for="fachadaCliente">Fachada</label>
                          @if($cliente->fachada)
                              <img src="{{ asset($cliente->fachada) }}" alt="Fachada" style="width: 200px;">
                          @endif
                          <input type="file" class="form-control" id="fachadaCliente" name="fachada">
                      </div>
                      <button type="submit" class="btn btn-primary">Actualizar</button>
                      <a href="{{ route('operaciones.clientes') }}" class="btn btn-secondary">Cancelar</a>
                  </form>
              </div>
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
 
@endsection