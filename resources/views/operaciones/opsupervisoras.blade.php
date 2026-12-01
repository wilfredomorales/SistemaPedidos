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
            <h1>SUPERVISORAS</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('supervisoras.index') }}">SUPERVISORAS</a></li>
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
@if(session('clientesNoEncontrados') || session('supervisorasNoEncontradas'))
    <div class="alert alert-danger p-4">
        <h4><i class="fas fa-exclamation-circle"></i> Atención:</h4>
        <p>Los siguientes datos no se encontraron y no fueron procesados:</p>

        @if(session('clientesNoEncontrados'))
            <h5 class="mt-3"><i class="fas fa-user-slash"></i> Clientes no encontrados:</h5>
            <ul class="list-group mb-3">
                @foreach(session('clientesNoEncontrados') as $cliente)
                    <li class="list-group-item list-group-item-warning">
                        {{ $cliente }}
                    </li>
                @endforeach
            </ul>
        @endif

        @if(session('supervisorasNoEncontradas'))
            <h5 class="mt-3"><i class="fas fa-user-tag"></i> Supervisoras no encontradas:</h5>
            <ul class="list-group">
                @foreach(session('supervisorasNoEncontradas') as $supervisora)
                    <li class="list-group-item list-group-item-danger">
                        {{ $supervisora }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif


              <div class="col-md-12">

                  <h2>Asignar contratos con Excel</h2>
                  <form action="{{ route('operaciones.cliente.asignarExcel') }}" method="POST" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group">
                          <label for="archivoExcel">Seleccione el archivo Excel:</label>
                          <input type="file" class="form-control" id="archivoExcel" name="archivoExcel" required>
                      </div>
                      <button type="submit" class="btn btn-primary">Subir</button>
                      <small class="form-text text-muted">
                          Columnas en la primera fila y en este orden: <strong>contrato, supervisora</strong>.
                      </small>
                  </form>
                  <br>

                  @if (session('success'))
                      <div class="alert alert-success">
                          {{ session('success') }}
                      </div>
                  @endif

                  <table id="example1" class="table table-bordered table-striped">
                      <thead>
                          <tr>
                              <th>ID</th>
                              <th>Nombre</th>
                              <th>Dirección</th>
                              <th>Teléfono</th>
                              <th>Foto</th>
                              <th>Opciones</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach($supervisoras as $supervisora)
                          <tr>
                              <td>{{ $supervisora->id }}</td>
                              <td>{{ $supervisora->nombre }}</td>
                              <td>{{ $supervisora->direccion }}</td>
                              <td>{{ $supervisora->telefono }}</td>
                              <td>
                                  @if($supervisora->foto)
                                      <img src="{{ asset($supervisora->foto) }}" alt="{{ $supervisora->nombre }}" width="50">
                                  @endif
                              </td>
                              <td>
                                  <a href="{{ route('supervisoras.show', $supervisora->id) }}" class="btn btn-info btn-sm">Ver</a>
                                  <a href="{{ route('supervisoras.edit', $supervisora->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                  <a href="{{ route('supervisoras.contratos', $supervisora->id) }}" class="btn btn-primary btn-sm">Contratos</a>
                                  <form action="{{ route('supervisoras.destroy', $supervisora->id) }}" method="POST" class="d-inline">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar esta supervisora?')">Eliminar</button>
                                  </form>
                              </td>
                          </tr>
                          @endforeach
                      </tbody>
                  </table>
          </div>
      </div>
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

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
</script>
@endsection
