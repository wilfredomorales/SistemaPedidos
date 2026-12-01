@extends('layouts.layout2')

@section('css')
@include('operaciones.partials.datatables-styles')
@endsection

@section('contenido')
        <!-- Pedidos Asignados -->
        <h1>Pedidos Asignados</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive supervisora-table-wrap">
            <table id="example2" class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre de la Sucursal</th>
                        <th>Mes</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidosAsig as $pedido)
                        <tr>
                            <td>{{ $pedido->nombreSucursal }}</td>
                            <td>{{ $pedido->mes }}</td>
                            <td>{{ ucfirst($pedido->estado) }}</td>
                            <td>
                                <a href="{{ route('supervisora.pedidos.edit', $pedido->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                @if($pedido->firma != 'Firma' && $pedido->firma != '')
                                    <form action="{{ route('supervisora.pedidos.confirmar', $pedido->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Confirmar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pedidos Confirmados -->
        <h1>Pedidos Confirmados</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive supervisora-table-wrap">
            <table id="example3" class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre de la Sucursal</th>
                        <th>Fecha de Creación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidosConf as $pedido)
                       
                            <tr>
                                <td>{{ $pedido->nombreSucursal }}</td>
                                <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge badge-success">Confirmado</span>
                                </td>
                                <td>
                                    <a href="{{ route('supervisora.pedidos.ver', $pedido->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Ver Detalles
                                    </a>
                                </td>
                            </tr>
                        
                    @endforeach
                </tbody>
            </table>
        </div>


        <!-- Pedidos Confirmados -->
        <h1>Pedidos Observados</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive supervisora-table-wrap">
            <table id="example3" class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre de la Sucursal</th>
                        <th>Fecha de Creación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidosObse as $pedido)
                       
                            <tr>
                                <td>{{ $pedido->nombreSucursal }}</td>
                                <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge badge-danger">Obervado</span>
                                </td>
                                <td>
                                    <a href="{{ route('supervisora.pedidos.ver', $pedido->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Ver Detalles
                                    </a>
                                </td>
                            </tr>
                        
                    @endforeach
                </tbody>
            </table>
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
