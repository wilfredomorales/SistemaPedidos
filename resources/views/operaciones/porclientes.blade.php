@extends('layouts.layout')

@section('css')
@include('operaciones.partials.datatables-styles')
@endsection

@section('contenido')
<br>
<div class="card">
<div class="card-body">
    <h1>REPORTE</h1>

    <!-- Formulario para seleccionar los meses y año -->
    <form id="filtro-compensaciones" method="POST" action="{{ route('reportes.porclientescargar') }}">
        @csrf
        <div class="row">
        	<div class="col-3">
        		<div class="form-group">
		            <label for="mes_inicio">Desde Mes:</label>
		            <select name="mes_inicio" id="mes_inicio" class="form-control">
		                <option value="1"  {{ $mesActual == 1 ? 'selected' : '' }}>Enero</option>
					    <option value="2"  {{ $mesActual == 2 ? 'selected' : '' }}>Febrero</option>
					    <option value="3"  {{ $mesActual == 3 ? 'selected' : '' }}>Marzo</option>
					    <option value="4"  {{ $mesActual == 4 ? 'selected' : '' }}>Abril</option>
					    <option value="5"  {{ $mesActual == 5 ? 'selected' : '' }}>Mayo</option>
					    <option value="6"  {{ $mesActual == 6 ? 'selected' : '' }}>Junio</option>
					    <option value="7"  {{ $mesActual == 7 ? 'selected' : '' }}>Julio</option>
					    <option value="8"  {{ $mesActual == 8 ? 'selected' : '' }}>Agosto</option>
					    <option value="9"  {{ $mesActual == 9 ? 'selected' : '' }}>Septiembre</option>
					    <option value="10" {{ $mesActual == 10 ? 'selected' : '' }}>Octubre</option>
					    <option value="11" {{ $mesActual == 11 ? 'selected' : '' }}>Noviembre</option>
					    <option value="12" {{ $mesActual == 12 ? 'selected' : '' }}>Diciembre</option>
		            </select>
		        </div>
        	</div>
        	<div class="col-3">
        		<div class="form-group">
		            <label for="mes_fin">Hasta Mes:</label>
		            <select name="mes_fin" id="mes_fin" class="form-control">
		                <option value="1"  {{ $mesActual == 1 ? 'selected' : '' }}>Enero</option>
					    <option value="2"  {{ $mesActual == 2 ? 'selected' : '' }}>Febrero</option>
					    <option value="3"  {{ $mesActual == 3 ? 'selected' : '' }}>Marzo</option>
					    <option value="4"  {{ $mesActual == 4 ? 'selected' : '' }}>Abril</option>
					    <option value="5"  {{ $mesActual == 5 ? 'selected' : '' }}>Mayo</option>
					    <option value="6"  {{ $mesActual == 6 ? 'selected' : '' }}>Junio</option>
					    <option value="7"  {{ $mesActual == 7 ? 'selected' : '' }}>Julio</option>
					    <option value="8"  {{ $mesActual == 8 ? 'selected' : '' }}>Agosto</option>
					    <option value="9"  {{ $mesActual == 9 ? 'selected' : '' }}>Septiembre</option>
					    <option value="10" {{ $mesActual == 10 ? 'selected' : '' }}>Octubre</option>
					    <option value="11" {{ $mesActual == 11 ? 'selected' : '' }}>Noviembre</option>
					    <option value="12" {{ $mesActual == 12 ? 'selected' : '' }}>Diciembre</option>
		            </select>
		        </div>
        	</div>
        	<div class="col-2">
        		<div class="form-group">
		            <label for="año">Año:</label>
		            <input type="number" name="año" id="año" class="form-control" value="{{ $añoActual }}">
		        </div>
        	</div>

          <div class="col-3">
          <div class="form-group">
            <label for="cliente_id">Clientes</label>
            <select name="cliente_nombre" id="cliente_nombre" class="form-control" required>
                <option value="">Seleccione un cliente</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->nombre }}">{{ $cliente->nombre }}</option>
                    <!-- Si tu modelo tiene otros campos como 'razon_social' o 'nombre_comercial', ajústalo -->
                    <!-- <option value="{{ $cliente->id }}">{{ $cliente->razon_social }}</option> -->
                @endforeach
            </select>
          </div>
        </div>

        </div>

        <button type="submit" class="btn btn-primary" id="cargar-datos">Cargar</button>
    </form>



@if($info_cliente)
    <div class="mb-4">
        <h4>Cliente: {{ $info_cliente->nombreSucursal }}</h4>
        <p>Supervisora: {{ $info_cliente->supervisora_nombre }}</p>
    </div>
@endif

<table id="example1" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th rowspan="2">Insumos</th>
            @foreach($meses_rango as $mes)
                <th colspan="2" class="text-center">{{ strtoupper(substr($mes, 0, 3)) }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach($meses_rango as $mes)
                <th>Cant</th>
                <th>Costo</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($insumos_organizados as $insumo)
            <tr>
                <td>{{ $insumo['articulo'] }}</td>
                @php
                    $total_fila = 0;
                @endphp
                @foreach($meses_rango as $mes)
                    @php
                        $datos_mes = $insumo['meses'][$mes];
                        $total_fila += $datos_mes['total'];
                    @endphp
                    <td class="text-right">{{ $datos_mes['cantidad'] > 0 ? number_format($datos_mes['cantidad'], 0) : '-' }}</td>
                    <td class="text-right">{{ $datos_mes['costo'] > 0 ?  number_format($datos_mes['costo'], 2) : '-' }}</td>
                @endforeach
            </tr>
        @endforeach


    </tbody>
</table>


  <!-- Tabla de Materiales Adicionales -->
<h4 class="mt-4">MATERIALES ADICIONALES</h4>
<table id="example7" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th rowspan="2">Materiales Adicionales</th>
            @foreach($meses_rango as $mes)
                <th colspan="2" class="text-center">{{ strtoupper(substr($mes, 0, 3)) }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach($meses_rango as $mes)
                <th>Cant</th>
                <th>Costo</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($materiales_adicionales_organizados as $material)
        <tr>
            <td>{{ $material['nombre'] }}</td>
            @php $total_fila = 0; @endphp
            @foreach($meses_rango as $mes)
                @php
                    $datos_mes = $material['meses'][$mes];
                    $total_fila += $datos_mes['total'];
                @endphp
                <td class="text-right">{{ $datos_mes['cantidad'] > 0 ? number_format($datos_mes['cantidad'], 0) : '-' }}</td>
                <td class="text-right">{{ $datos_mes['costo'] > 0 ? number_format($datos_mes['costo'], 2) : '-' }}</td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>


  <!-- Tabla de Utensilios -->
  <h4 class="mt-4">UTENSILIOS</h4>
  <table id="example3" class="table table-bordered table-striped">
      <thead>
          <tr>
              <th rowspan="2">Utensilios</th>
              @foreach($meses_rango as $mes)
                  <th colspan="2" class="text-center">{{ strtoupper(substr($mes, 0, 3)) }}</th>
              @endforeach
          </tr>
          <tr>
              @foreach($meses_rango as $mes)
                  <th>Cant</th>
                  <th>Costo</th>
              @endforeach
          </tr>
      </thead>
      <tbody>
          @foreach($utensilios_organizados as $utensilio)
          <tr>
              <td>{{ $utensilio['nombre'] }}</td>
              @php $total_fila = 0; @endphp
              @foreach($meses_rango as $mes)
                  @php
                      $datos_mes = $utensilio['meses'][$mes];
                      $total_fila += $datos_mes['total'];
                  @endphp
                  <td>{{ $datos_mes['cantidad'] > 0 ? $datos_mes['cantidad'] : '-' }}</td>
                  <td>{{ $datos_mes['costo'] > 0 ? number_format($datos_mes['costo'], 2) : '-' }}</td>
              @endforeach
          </tr>
          @endforeach
      </tbody>
  </table>



   <!-- Tabla 1: Insumos Higiénicos -->
<h4 class="mt-4">INSUMOS HIGIÉNICOS</h4>
<table id="example5" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th rowspan="2">Insumos Higiénicos</th>
            @foreach($meses_rango as $mes)
                <th colspan="2" class="text-center">{{ strtoupper(substr($mes, 0, 3)) }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach($meses_rango as $mes)
                <th>Cant</th>
                <th>Costo</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($insumos_higienicos_organizados as $insumo)
            <tr>
                <td>{{ $insumo['articulo'] }}</td>
                @php $total_fila = 0; @endphp
                @foreach($meses_rango as $mes)
                    @php
                        $datos_mes = $insumo['meses'][$mes];
                        $total_fila += $datos_mes['total'];
                    @endphp
                    <td class="text-right">{{ $datos_mes['cantidad'] > 0 ? number_format($datos_mes['cantidad'], 0) : '-' }}</td>
                    <td class="text-right">{{ $datos_mes['costo'] > 0 ? number_format($datos_mes['costo'], 2) : '-' }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Resumen -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Resumen</h5>
            </div>
            <div class="card-body">
                <p><strong>Período:</strong> {{ $mes_inicio_nombre }} - {{ $mes_fin_nombre }} {{ $añoActual }}</p>
                <p><strong>Cliente:</strong> {{ $cliente_nombre }}</p>

            </div>
        </div>
    </div>
</div>
</div>







  </div>
@endsection

@section('js')
@include('operaciones.partials.datatables-scripts')
<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
<script>
$(function () {
    // Configurar DataTables individuales como antes
    $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "pageLength": 50,
        "buttons": ["copy", "csv", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

    $("#example3").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "pageLength": 50,
        "buttons": ["copy", "csv", "print", "colvis"]
    }).buttons().container().appendTo('#example3_wrapper .col-md-6:eq(0)');

    $("#example5").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "pageLength": 50,
        "buttons": ["copy", "csv", "print", "colvis"]
    }).buttons().container().appendTo('#example5_wrapper .col-md-6:eq(0)');

     $("#example7").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "pageLength": 50,
        "buttons": ["copy", "csv", "print", "colvis"]
    }).buttons().container().appendTo('#example7_wrapper .col-md-6:eq(0)');

    // Botón personalizado para exportar TODAS las tablas en UNA hoja
    var buttonExportAll = '<button id="export-all-excel-one-sheet" class="btn btn-success ml-2">' +
                          '<i class="fas fa-file-excel"></i> Exportar (.xlsx)</button>';

    $('.dataTables_wrapper .col-md-6:eq(0)').first().append(buttonExportAll);

    // Evento para el botón
    $('#export-all-excel-one-sheet').on('click', function() {
        exportarTodasTablasEnUnaHoja();
    });
});

function exportarTodasTablasEnUnaHoja() {
    var wb = XLSX.utils.book_new();
    var ws = XLSX.utils.aoa_to_sheet([[]]);

    var currentRow = 0;

    // Encabezado
    XLSX.utils.sheet_add_aoa(ws, [
        ['REPORTE COMPLETO - {{ $cliente_nombre }}'],
        ['Período: {{ $mes_inicio_nombre }} - {{ $mes_fin_nombre }} '],
        ['Fecha: ' + new Date().toLocaleDateString()],
        [''] // Fila vacía
    ], {origin: {r: currentRow, c: 0}});

    currentRow += 5;

    // Función para agregar tabla
    function agregarTabla(tablaId, titulo) {
        var tabla = document.getElementById(tablaId);
        if (!tabla) return currentRow;

        var clone = tabla.cloneNode(true);
        $(clone).removeClass('dataTable').find('*').removeClass().removeAttr('style');

        var tableData = XLSX.utils.table_to_sheet(clone, {raw: true});
        var data = XLSX.utils.sheet_to_json(tableData, {header: 1});

        // Agregar título
        XLSX.utils.sheet_add_aoa(ws, [[titulo]], {origin: {r: currentRow, c: 0}});
        currentRow += 2;

        // Agregar datos
        if (data.length > 0) {
            for (var i = 0; i < data.length; i++) {
                if (data[i].length > 0) {
                    XLSX.utils.sheet_add_aoa(ws, [data[i]], {origin: {r: currentRow + i, c: 0}});
                }
            }
            currentRow += data.length;
        }

        // Separación entre tablas
        currentRow += 3;

        return currentRow;
    }

    // Agregar las 4 tablas
    agregarTabla('example1', 'INSUMOS');
    agregarTabla('example3', 'UTENSILIOS');
    agregarTabla('example5', 'INSUMOS HIGIÉNICOS');
    agregarTabla('example7', 'MATERIALES ADICIONALES'); // NUEVA TABLA



    // Agregar la hoja al workbook
    XLSX.utils.book_append_sheet(wb, ws, "Reporte Completo");

    // Descargar
    var fecha = new Date().toISOString().slice(0,10);
    var nombreArchivo = 'Reporte_Completo_{{ $cliente_nombre }}_' + fecha + '.xlsx';
    XLSX.writeFile(wb, nombreArchivo);
}
</script>
@endsection
