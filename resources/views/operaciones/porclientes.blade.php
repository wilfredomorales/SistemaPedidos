<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LA ESTRELLA</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="{{asset('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback')}}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{asset('https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css')}}">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{asset('assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
  <!-- iCheck -->
  <link rel="stylesheet" href="{{asset('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('assets/css/adminlte.min.css')}}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{asset('assets/plugins/daterangepicker/daterangepicker.css')}}">
  <!-- summernote -->
  <link rel="stylesheet" href="{{asset('assets/plugins/summernote/summernote-bs4.min.css')}}">
   <!-- DataTables -->
  <link rel="stylesheet" href="{{asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="{{asset('assets/img/AdminLTELogo.png')}}" alt="BIENVENIDO AL SISTEMA" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index3.html" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

     
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="{{asset('assets/img/AdminLTELogo.png')}}" alt="ESTRELLA LOGO" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">OPERACIONES</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset('assets/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">NOMBRE DE USUARIO</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
        
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                CONTRATOS
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">6</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('operaciones/clientes')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>CLIENTE</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('operaciones/pedidomaterial')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>PEDIDO DE MATERIAL</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('operaciones/asignarpedidos')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ASIGNAR PEDIDOS DE MATERIAL</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('materiales')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>GESTIONAR MATERIALES ADICIONALES</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('utensilios')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>GESTIONAR UTENSILIOS</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('operaciones/supervisoras')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>SUPERVISORAS</p>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
                REPORTES
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('reportes/controldec')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>CONTROL DE COMPENSACIONES</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('reportes/pedidodem')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>PEDIDO DE MATERIAL</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('reportes/materialadi')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>MATERIAL ADICIONAL</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('reportes/porclientes')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>REPORTE POR CLIENTES</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tree"></i>
              <p>
                GESTION DE USUARIOS
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('users')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>usuarios</p>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                CERRAR SESION
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                </form>
              </li>
            </ul>
          </li>
          

          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    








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


 




  <footer class="main-footer">
    <strong>Copyright &copy; 2024 <a href="https://adminlte.io">WILFREDO</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.2.0
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{asset('assets/plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{asset('assets/plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{asset('assets/plugins/moment/moment.min.js')}}"></script>
<script src="{{asset('assets/plugins/daterangepicker/daterangepicker.js')}}"></script>

<!-- Tempusdominus Bootstrap 4 -->
<script src="{{asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>

<!-- Summernote -->
<script src="{{asset('assets/plugins/summernote/summernote-bs4.min.js')}}"></script>

<!-- AdminLTE App -->
<script src="{{asset('assets/js/adminlte.js')}}"></script>

<!-- DataTables  & Plugins -->
<script src="{{asset('assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/jszip/jszip.min.js')}}"></script>
<script src="{{asset('assets/plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('assets/plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>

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


<!--
<script src="{{asset('https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js')}}"></script>
<script src="{{asset('https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js')}}"></script>
<script src="{{asset('https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js')}}"></script>
-->
</body>
</html>
