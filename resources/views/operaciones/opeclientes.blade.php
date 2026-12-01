@extends('layouts.layout')

@section('css')
@include('operaciones.partials.datatables-styles')
@endsection

@section('contenido')
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>CLIENTES</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('operaciones.clientes') }}">CLIENTES</a></li>
              <li class="breadcrumb-item active">OTROS</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>





    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            @if(session('contratosNoEncontrados'))
              <div class="alert alert-warning mt-3">
                  <h4><i class="fas fa-exclamation-triangle"></i> Contratos no encontrados:</h4>
                  <ul class="list-group">
                      @foreach(session('contratosNoEncontrados') as $contrato)
                          <li class="list-group-item">{{ $contrato }}</li>
                      @endforeach
                  </ul>
              </div>
            @endif

            <div class="card">
              <div class="card-header">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#nuevoClienteModal">NUEVO CLIENTE</button>

          <!-- Botón para abrir el modal -->
          <button type="button" class="btn btn-success" data-toggle="modal" data-target="#uploadExcelModal">
              Agregar desde Excel
          </button>

          <!-- Modal -->
          <div class="modal fade" id="uploadExcelModal" tabindex="-1" aria-labelledby="uploadExcelModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="uploadExcelModalLabel">Subir archivo Excel</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <!-- Contenido del modal -->
                  <form action="{{ url('operaciones/clientes/upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                      <label for="excelFile">Seleccionar archivo Excel</label>
                      <input type="file" class="form-control" id="excel_file" name="excel_file" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Subir</button>
                    <small class="form-text text-muted">
                      Columna requerida en la primera fila: <strong>contrato</strong>.
                    </small>
                  </form>
                </div>
              </div>
            </div>
          </div>


          <!-- Cargar presupuesto desde Excel -->
          <button type="button" class="btn btn-success" data-toggle="modal" data-target="#PresupuestosModal">
              Cargar Presupuestos
          </button>

          <!-- Modal para Cargar Presupuestos -->
          <div class="modal fade" id="PresupuestosModal" tabindex="-1" aria-labelledby="PresupuestosModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="PresupuestosModalModalLabel">Subir Presupuestos</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <!-- Contenido del modal -->
                  <form action="{{ url('operaciones/clientes/uploadPresupuesto') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                      <label for="excelFile">Seleccionar archivo Excel</label>
                      <input type="file" class="form-control" id="excel_file" name="excel_file" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Subir</button>
                    <small class="form-text text-muted">
                      Columnas en la primera fila y en este orden: <strong>contrato, monto</strong>.
                    </small>
                  </form>
                </div>
              </div>
            </div>
          </div>




              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <h2>Lista de Clientes</h2>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                      <tr>
                          <th>ID</th>
                          <th>Nombre Contrato</th>
                          <th>Dirección</th>
                          <th>Teléfono</th>
                          <th>NIT</th>
                          <th>Fachada</th>
                          <th>Opciones</th>
                      </tr>
                  </thead>
                   <tbody>
                      @foreach($clientes as $cliente)
                          <tr>
                              <td>{{ $cliente->id }}</td>
                              <td>{{ $cliente->nombre }}</td>
                              <td>{{ $cliente->direccion }}</td>
                              <td>{{ $cliente->telefono }}</td>
                              <td>{{ $cliente->nit }}</td>
                              <td>
                                  @if($cliente->fachada)
                                      <img src="{{ asset($cliente->fachada) }}" alt="Fachada" style="width: 100px;">
                                  @else
                                      No hay imagen
                                  @endif
                              </td>
                              <td>
                                  <a href="{{ route('operaciones.clientes.show', $cliente->id) }}" class="btn btn-info btn-sm">Ver</a>
                                  <a href="{{ route('operaciones.clientes.edit', $cliente->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                  <form action="{{ route('operaciones.clientes.destroy', $cliente->id) }}" method="POST" style="display:inline-block;">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este cliente?')">Eliminar</button>
                                  </form>
                              </td>
                          </tr>
                      @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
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

  <!-- /.content-wrapper -->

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
            <label for="nombreCliente">Nombre Contrato</label>
            <input type="text" required class="form-control" id="nombreCliente" name="nombre" placeholder="Nombre">
          </div>
          <div class="form-group">
            <label for="montopCliente">Monto Presupuesto</label>
            <input type="int" required class="form-control" id="montopCliente" name="montop" placeholder="Monto Presupuesto">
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
            <label for="responsableCliente">Responsable</label>
            <input type="text" class="form-control" id="responsableCliente" name="responsable" placeholder="RESPONSABLE">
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

@section('js')
@include('operaciones.partials.datatables-scripts')
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
@endsection
