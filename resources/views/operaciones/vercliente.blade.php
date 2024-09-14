@extends('layouts.layout')
@section('contenido')
        <div class="row">
          <div class="col-12">
            
            <div class="card">
              <div class="container mt-5">
                <h2>Detalles del Cliente</h2>
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <td>{{ $cliente->id }}</td>
                    </tr>
                    <tr>
                        <th>Nombre Contrato</th>
                        <td>{{ $cliente->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Dirección</th>
                        <td>{{ $cliente->direccion }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono</th>
                        <td>{{ $cliente->telefono }}</td>
                    </tr>
                    <tr>
                        <th>NIT</th>
                        <td>{{ $cliente->nit }}</td>
                    </tr>
                    <tr>
                        <th>RESPONSABLE</th>
                        <td>{{ $cliente->responsable }}</td>
                    </tr>
                    <tr>
                        <th>Fachada</th>
                        <td>
                            @if($cliente->fachada)
                                <img src="{{ asset($cliente->fachada) }}" alt="Fachada" style="width: 200px;">
                            @else
                                No hay imagen
                            @endif
                        </td>
                    </tr>
                </table>
                <a href="{{ route('operaciones.clientes') }}" class="btn btn-primary">Volver a la lista</a>
            </div>
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      

<div class="modal fade" id="nuevoClienteModal" tabindex="-1" aria-labelledby="nuevoClienteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="nuevoClienteModalLabel">Nuevo Cliente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{url('operaciones/clientes/store')}}" method="POST" enctype="multipart/form-data">
          @csrf <!-- Este es un token de seguridad utilizado en Laravel -->
          <div class="form-group">
            <label for="nombreCliente">Nombre</label>
            <input type="text" class="form-control" id="nombreCliente" name="nombre" placeholder="Nombre">
          </div>
          <div class="form-group">
            <label for="direccionCliente">Dirección</label>
            <input type="text" class="form-control" id="direccionCliente" name="direccion" placeholder="Dirección">
          </div>
          <div class="form-group">
            <label for="telefonoCliente">Teléfono</label>
            <input type="text" class="form-control" id="telefonoCliente" name="telefono" placeholder="Teléfono">
          </div>
          <div class="form-group">
            <label for="nitCliente">NIT</label>
            <input type="text" class="form-control" id="nitCliente" name="nit" placeholder="NIT">
          </div>
          <div class="form-group">
            <label for="fachadaCliente">Fachada</label>
            <input type="file" class="form-control" id="fachadaCliente" name="fachada">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

 @endsection





