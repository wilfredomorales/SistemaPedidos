@extends('layouts.layout')

@section('css')
@include('operaciones.partials.datatables-styles')
@endsection

@section('contenido')
<br>
<div class="card">
<div class="card-body">
    <h1>Control de Compensaciones</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (!empty($periodo))
        <p class="text-muted">Periodo: {{ $periodo }}</p>
    @endif

    <form id="filtro-compensaciones" method="POST" action="{{ route('reportes.controldeccargar') }}">
        @csrf
        <div class="row">
            <div class="col-3">
                <div class="form-group">
                    <label for="mes_inicio">Desde Mes:</label>
                    <select name="mes_inicio" id="mes_inicio" class="form-control" required>
                        @foreach ($meses as $numero => $nombreMes)
                            <option value="{{ $numero }}" {{ old('mes_inicio', $mesInicio) == $numero ? 'selected' : '' }}>{{ $nombreMes }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label for="mes_fin">Hasta Mes:</label>
                    <select name="mes_fin" id="mes_fin" class="form-control" required>
                        @foreach ($meses as $numero => $nombreMes)
                            <option value="{{ $numero }}" {{ old('mes_fin', $mesFin) == $numero ? 'selected' : '' }}>{{ $nombreMes }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label for="año">Año:</label>
                    <input type="number" name="año" id="año" class="form-control" min="1900" max="2100" value="{{ old('año', $anio) }}" required>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" id="cargar-datos">Cargar</button>
    </form>

    <table id="example1" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>CONTRATO</th>
                <th>SUPERVISORA</th>
                <th>PRESUPUESTO</th>
                <th>SOLICITADO</th>
                <th>DIFERENCIA</th>
                <th>ESTADO</th>

            </tr>
        </thead>
        <tbody>

            @foreach ($pedidos as $pedido)
			<tr>
			    <td>{{ $pedido->nombreSucursal }}</td>
			    <td>{{ $pedido->nombre }}</td>
			    <td>{{ $pedido->montoP }}</td>
			    <td>{{ number_format($pedido->total_insumos, 2) }}</td>
			    <td>{{ number_format($pedido->montoP - $pedido->total_insumos, 2) }}</td>
			    <td>
		            @if ($pedido->total_insumos > $pedido->montoP)
		                SE PASÓ DEL PRESUPUESTO
		            @elseif ($pedido->total_insumos == $pedido->montoP)
		                DENTRO DEL PRESUPUESTO
		            @else
		                AHORRO
		            @endif
		        </td>

			</tr>
			@endforeach
        </tbody>
    </table>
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
  });
</script>
@endsection
