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
                                            <span class="badge badge-{{ $pedido->estado == 'confirmado' ? 'success' : ($pedido->estado == 'observado' ? 'warning' : 'secondary') }}">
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
                            <a href="{{ route('operaciones.pedidos.reasignar', $pedido->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-exchange-alt"></i> Reasignar
                            </a>
                            <a href="{{ route('operaciones.pedidos.cerrar', $pedido->id) }}" class="btn btn-sm btn-danger">
                                <i class="fas fa-times-circle"></i> Cerrar
                            </a>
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
                            <a href="{{ route('operaciones.pedidos.reasignar', $pedido->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-exchange-alt"></i> Reasignar
                            </a>
                            <a href="{{ route('operaciones.pedidos.cerrar', $pedido->id) }}" class="btn btn-sm btn-danger">
                                <i class="fas fa-times-circle"></i> Cerrar
                            </a>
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
</body>
</html>
