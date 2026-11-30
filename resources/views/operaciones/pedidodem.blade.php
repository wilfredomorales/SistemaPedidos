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
    <h1>Pedido de Material</h1>
        
    <!-- Formulario para seleccionar los meses y año -->
    <form id="filtro-compensaciones" method="POST" action="{{ route('reportes.pedidodemcargar') }}">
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
        	<div class="col-3">
        		<div class="form-group">
		            <label for="año">Año:</label>
		            <input type="number" name="año" id="año" class="form-control" value="{{ $añoActual }}">
		        </div>	
        	</div>
        </div>
        <button type="submit" class="btn btn-primary" id="cargar-datos">Cargar</button>
    </form>

    <table id="example1" class="table table-bordered table-striped">
        <thead>
          <!-- Primera fila: Encabezados que abarcan varias columnas -->
          <tr>
              <th colspan="4" style="text-align: center;">PEDIDO ORIGINAL</th>
              <th colspan="2" style="text-align: center;">SUPERVISORA</th>
              <th colspan="2" style="text-align: center;">OPERACIONES</th>
          </tr>
            <tr>
                <th>CONTRATO</th>
                <th>PRODUCTO</th>
                <th>CANTIDAD</th>
                <th>SUPERVISORA ASIGNADA</th>
                <th>PEDIDO</th>
                <th>OBSERVACIONES</th>
                <th>PEDIDO</th>
                <th>OBSERVACIONES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedidos as $pedido)
            <tr>
                <td>{{ $pedido->nombreSucursal }}</td>
                <td>{{ $pedido->articulo }}</td>
                <td>{{ $pedido->cantidad }}</td>
                <td>{{ $pedido->nombre }}</td>
                <td>{{ $pedido->pedidoextra }}</td>
                <td>{{ $pedido->observacion }}</td>
                <td>..</td>
                <td>..</td>          
            </tr>
            @endforeach
        </tbody>
    </table>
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
<!--
<script src="{{asset('https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js')}}"></script>
<script src="{{asset('https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js')}}"></script>
<script src="{{asset('https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js')}}"></script>
-->

<script>
    $(document).ready(function() {
        $('#example1').DataTable(); // Asegúrate de usar el id correcto de la tabla
    });
    $('#miTabla').DataTable().destroy(); // Destruye la tabla existente si ya fue inicializada
    $('#miTabla').DataTable();
</script>
</body>
</html>
