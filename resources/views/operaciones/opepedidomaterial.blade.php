@extends('layouts.layout')

@section('css')
@include('operaciones.partials.datatables-styles')
<style type="text/css">
    .modal-dialog {
        max-width: 500px;
        margin: 1.75rem auto;
    }

    .modal-content {
        border-radius: 10px;
        padding: 15px;
    }

    .modal-header {
        border-bottom: none;
    }

    .modal-footer {
        border-top: none;
    }

    .modal-body {
        padding: 20px;
    }

    .form-control {
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
  </style>
@endsection

@section('contenido')
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">

      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="container mt-2">
                  <h2>Subir Pedido de Material</h2>
                  <form action="{{ route('operaciones.pedidos.upload') }}" method="POST" enctype="multipart/form-data">
                      @csrf
                      <!-- Selección de mes -->
                      <div class="form-group">
                          <label for="mesSelect">Seleccionar Mes:</label>
                          <select id="mesSelect" name="mes" class="form-control" required>
                              <option value="">Seleccione un mes</option>
                              <option value="Enero">Enero</option>
                              <option value="Febrero">Febrero</option>
                              <option value="Marzo">Marzo</option>
                              <option value="Abril">Abril</option>
                              <option value="Mayo">Mayo</option>
                              <option value="Junio">Junio</option>
                              <option value="Julio">Julio</option>
                              <option value="Agosto">Agosto</option>
                              <option value="Septiembre">Septiembre</option>
                              <option value="Octubre">Octubre</option>
                              <option value="Noviembre">Noviembre</option>
                              <option value="Diciembre">Diciembre</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="archivoExcel">Seleccione el archivo Excel:</label>
                          <input type="file" class="form-control" id="archivoExcel" name="archivoExcel" required>
                      </div>
                      <button type="submit" class="btn btn-primary">Subir</button>
                      <small class="form-text text-muted">
                          Columnas en la primera fila y en este orden: <strong>contrato, producto, cantidad</strong>.
                      </small>
                  </form>
              </div>
              @if (session('clientes_no_encontrados'))
                  <div class="alert alert-danger">
                      <strong>Atención:</strong> Los siguientes clientes no se encontraron en el sistema y no se cargaron sus pedidos:
                      <ul>
                          @foreach (session('clientes_no_encontrados') as $cliente)
                              <li>{{ $cliente }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif

              @if (session('success'))
                  <div class="alert alert-success">
                      {{ session('success') }}
                  </div>
              @endif
              <!-- /.card-header -->
              <div class="container mt-5">
               <div class="d-flex justify-content-between align-items-center mb-3">
                  <h1>Pedidos de Material</h1>
                  <button class="btn btn-primary" data-toggle="modal" data-target="#asignarPedidosModal">Asignar Pedidos</button>
              </div>
              <table id="example1" class="table table-bordered table-striped">
                  <thead>
                      <tr>
                          <th>ID Pedido</th>
                          <th>Nombre Sucursal</th>
                          <th>Nombre Supervisora</th>
                          <th>Mes</th>
                          <th>Firma</th>
                          <th>Fecha</th>
                          <th>Opciones</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($pedidos as $pedido)
                      <tr>
                          <td>{{ $pedido->id }}</td>
                          <td>{{ $pedido->nombreSucursal }}</td>
                          <td>{{ $pedido->nombreSupervisora }}</td>
                          <td>{{ $pedido->mes }}</td>
                          <td>{{ $pedido->firma }}</td>
                          <td>{{ $pedido->fecha }}</td>
                          <td>
                              <a href="{{ route('operaciones.pedidomaterial.show', $pedido->id) }}" class="btn btn-info btn-sm">Ver</a>
                              <!--
                              <a href="{{ route('operaciones.pedidomaterial.edit', $pedido->id) }}" class="btn btn-primary btn-sm">Editar</a>
                              <form action="{{ route('operaciones.pedidomaterial.destroy', $pedido->id) }}" method="POST" style="display:inline-block;">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                              </form>
                              -->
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

  <!-- Modal -->
  <div class="modal fade" id="asignarPedidosModal" tabindex="-1" role="dialog" aria-labelledby="asignarPedidosModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="asignarPedidosModalLabel">Asignar Pedidos de Materiales</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <form action="{{ route('pedidos.asignar') }}" method="POST">
                  @csrf
                  <div class="modal-body">
                      <div class="form-group">
                          <label for="mes">Mes</label>
                          <select name="mes" id="mes" class="form-control" required>
                              <option value="Enero">Enero</option>
                              <option value="Febrero">Febrero</option>
                              <option value="Marzo">Marzo</option>
                              <option value="Abril">Abril</option>
                              <option value="Mayo">Mayo</option>
                              <option value="Junio">Junio</option>
                              <option value="Julio">Julio</option>
                              <option value="Agosto">Agosto</option>
                              <option value="Septiembre">Septiembre</option>
                              <option value="Octubre">Octubre</option>
                              <option value="Noviembre">Noviembre</option>
                              <option value="Diciembre">Diciembre</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="anio">Año</label>
                          <select name="anio" id="anio" class="form-control" required>
                              @for($i = date('Y')+1; $i >= 2020; $i--)
                                  <option value="{{ $i }}">{{ $i }}</option>
                              @endfor
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="supervisora_id">Supervisora</label>
                          <select name="supervisora_id" id="supervisora_id" class="form-control" required>
                              @foreach($supervisoras as $supervisora)
                                  <option value="{{ $supervisora->id }}">{{ $supervisora->nombre }}</option>
                              @endforeach
                          </select>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                      <button type="submit" class="btn btn-primary">Asignar Pedidos</button>
                  </div>
              </form>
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
