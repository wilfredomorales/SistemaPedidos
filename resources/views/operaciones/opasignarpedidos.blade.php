@extends('layouts.layout')

@section('css')
@include('operaciones.partials.datatables-styles')
@endsection

@section('contenido')
<!-- Content Header (Page header) -->
    <section class="content-header">

    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">


        <!-- Tabla de pedidos asignados -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Pedidos Asignados</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table id="example2" class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>Supervisora</th>
                                    <th>Pedido</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pedidosAsignados as $pedido)
                                    <tr>
                                        <td>{{ $pedido->supervisora->nombre }}</td>
                                        <td>{{ $pedido->nombreSucursal }}</td>
                                        <td>
                                            <span class="badge badge-{{ $pedido->estado == 'CONFIRMADO' ? 'success' : ($pedido->estado == 'OBSERVADO' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($pedido->estado) }}
                                            </span>
                                        </td>
                                        <td>
                                          <a href="#" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#eliminarModal{{ $pedido->id }}">
                                <i class="fas fa-trash"></i> Eliminar</a>
                                      </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>



<!-- Modales para eliminar pedido asignado -->
@foreach($pedidosAsignados as $pedido)
<div class="modal fade" id="eliminarModal{{ $pedido->id }}" tabindex="-1" role="dialog" aria-labelledby="eliminarModalLabel{{ $pedido->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adjuntarPdfModalLabelConfirmado{{ $pedido->id }}">ELIMINAR PEDIDO ASIGNADO #{{ $pedido->id }} --{{ $pedido->nombreSucursal }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('operaciones.pedidos.eliminarflotante', $pedido->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <h4 class="mb-3">¿Estás seguro de eliminar este pedido?</h4>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn btn-danger" id="confirmarEliminar">
                    <i class="fas fa-trash"></i> Sí, Eliminar
                </button>
              </div>
            </form>
        </div>
    </div>
</div>
@endforeach


  <div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">Pedidos Confirmados</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table id="example1" class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Supervisora</th>
                    <th>Pedido</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                    <th>PDF Adjuntado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedidosConfirmados as $pedido)
                    <tr>
                        <td>{{ $pedido->supervisora->nombre }}</td>
                        <td>{{ $pedido->nombreSucursal }}</td>
                        <td>
                            <span class="badge badge-success">Confirmado</span>
                        </td>
                        <td>
                            <form action="{{ route('operaciones.pedidos.reasignar', $pedido->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning">
                                    <i class="fas fa-exchange-alt"></i> Reasignar
                                </button>
                            </form>
                            <form action="{{ route('operaciones.pedidos.cerrar', $pedido->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-times-circle"></i> Cerrar
                                </button>
                            </form>
                            <a href="{{ route('operaciones.pedidos.editar', $pedido->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="{{ route('operaciones.pedidos.ver', $pedido->id) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i> Ver Pedido
                            </a>
                            <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#adjuntarPdfModalConfirmado{{ $pedido->id }}">
                                <i class="fas fa-file-upload"></i> Adjuntar PDF
                            </a>

                        </td>
                        <td>
                            @if($pedido->pdf_respaldo)
                                <span class="badge badge-success">PDF Adjuntado</span>
                                <a href="{{ asset('pedidos_pdfs/' . $pedido->pdf_respaldo) }}" target="_blank" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-file-pdf"></i> Ver PDF
                                </a>
                            @else
                                <span class="badge badge-secondary">No adjuntado</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Pedidos Observados</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table id="example3" class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Supervisora</th>
                    <th>Pedido</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                    <th>PDF Adjuntado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedidosObservados as $pedido)
                    <tr>
                        <td>{{ $pedido->supervisora->nombre }}</td>
                        <td>{{ $pedido->nombreSucursal }}</td>
                        <td>
                            <span class="badge badge-warning">Observado</span>
                        </td>
                        <td>
                            <form action="{{ route('operaciones.pedidos.reasignar', $pedido->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning">
                                    <i class="fas fa-exchange-alt"></i> Reasignar
                                </button>
                            </form>
                            <form action="{{ route('operaciones.pedidos.cerrar', $pedido->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-times-circle"></i> Cerrar
                                </button>
                            </form>
                            <a href="{{ route('operaciones.pedidos.editar', $pedido->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="{{ route('operaciones.pedidos.ver', $pedido->id) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i> Ver Pedido
                            </a>
                            <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#adjuntarPdfModalObservado{{ $pedido->id }}">
                                <i class="fas fa-file-upload"></i> Adjuntar PDF
                            </a>
                        </td>
                        <td>
                            @if($pedido->pdf_respaldo)
                                <span class="badge badge-success">PDF Adjuntado</span>
                                <a href="{{ asset('pedidos_pdfs/' . $pedido->pdf_respaldo) }}" target="_blank" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-file-pdf"></i> Ver PDF
                                </a>
                            @else
                                <span class="badge badge-secondary">No adjuntado</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


<!-- Modales para Adjuntar PDF -->
@foreach($pedidosConfirmados as $pedido)
<div class="modal fade" id="adjuntarPdfModalConfirmado{{ $pedido->id }}" tabindex="-1" role="dialog" aria-labelledby="adjuntarPdfModalLabelConfirmado{{ $pedido->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adjuntarPdfModalLabelConfirmado{{ $pedido->id }}">Adjuntar PDF al Pedido #{{ $pedido->id }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('operaciones.pedidos.adjuntarPdf', $pedido->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="pdf">Subir PDF</label>
                        <input type="file" name="pdf" class="form-control-file" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Adjuntar PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@foreach($pedidosObservados as $pedido)
<div class="modal fade" id="adjuntarPdfModalObservado{{ $pedido->id }}" tabindex="-1" role="dialog" aria-labelledby="adjuntarPdfModalLabelObservado{{ $pedido->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adjuntarPdfModalLabelObservado{{ $pedido->id }}">Adjuntar PDF al Pedido #{{ $pedido->id }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('operaciones.pedidos.adjuntarPdf', $pedido->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="pdf">Subir PDF</label>
                        <input type="file" name="pdf" class="form-control-file" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Adjuntar PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach


                <div class="card card-danger">
                    <div class="card-header">
                        <h3 class="card-title">Pedidos Cerrados</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table id="example5" class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>Mes</th>
                                    <th>Fecha</th>
                                    <th>Supervisora</th>
                                    <th>Pedido</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pedidosCerrados as $pedido)
                                    <tr>
                                        <td>{{ $pedido->mes }}</td>
                                        <td>{{ $pedido->fecha}}</td>
                                        <td>{{ $pedido->supervisora->nombre }}</td>
                                        <td>{{ $pedido->nombreSucursal }}</td>
                                        <td>
                                            <span class="badge badge-danger">Cerrado</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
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

  $(function () {
    $("#example3").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example3_wrapper .col-md-6:eq(0)');
    $('#example4').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });

  $(function () {
    $("#example5").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
      "order": [[0, 'desc']] // Orden descendente por la primera columna
    }).buttons().container().appendTo('#example5_wrapper .col-md-6:eq(0)');
    $('#example6').DataTable({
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
