@extends('layouts.layout')

@section('css')
@include('operaciones.partials.datatables-styles')
<style type="text/css">
    .signature-container {
        border: 1px solid #ccc;
        width: 300px;
        height: 150px;
    }

    .signature-pad {
        width: 100%;
        height: 100%;
        touch-action: none;
    }

    .current-signature {
        display: block;
        margin-top: 10px;
        max-width: 300px;
    }

  </style>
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
          <h1>Editar Supervisora</h1>
    <form action="{{ route('supervisoras.update', $supervisora->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $supervisora->nombre }}" required>
        </div>
        <div class="form-group">
            <label for="direccion">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="{{ $supervisora->direccion }}" required>
        </div>
        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ $supervisora->telefono }}" required>
        </div>
        <div class="form-group">
            <label for="ci">C.I.</label>
            <input type="text" name="ci" class="form-control" value="{{ $supervisora->ci }}" required>
        </div>
        <div class="form-group">
            <label for="foto">Foto</label>
            <input type="file" name="foto" class="form-control-file">
            @if($supervisora->foto)
                <img src="{{ asset($supervisora->foto) }}" alt="{{ $supervisora->nombre }}" class="img-fluid mt-2" width="100">
                <small class="form-text text-muted">Deja este campo en blanco si no deseas cambiar la foto.</small>
            @endif
        </div>

         <!-- Campo para la firma -->
       <div class="form-group">
          <label for="signature">Firma</label>
          <div class="signature-container">
              <canvas id="signature-pad" class="signature-pad"></canvas>
          </div>
          <input type="hidden" name="firma" id="firma" value="{{ $supervisora->firma }}">
          <button type="button" id="clear-signature">Limpiar</button>
          <button type="button" id="save-signature">Guardar Firma</button>
      </div>

      @if($supervisora->firma)
          <div class="form-group">
              <label for="current-signature">Firma Actual</label>
              <img src="{{ asset('firmas/' . $supervisora->firma) }}" alt="Firma actual" class="current-signature">
          </div>
      @endif


        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('supervisoras.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

  <!-- /.content-wrapper -->
@endsection

@section('js')
<script src="{{asset('assets/js/demo.js')}}"></script>
<script src="{{asset('assets/js/pages/dashboard.js')}}"></script>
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
<script type="text/javascript">
  document.addEventListener("DOMContentLoaded", function() {
    var canvas = document.getElementById('signature-pad');
    var ctx = canvas.getContext('2d');
    var isDrawing = false;

    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('touchstart', startDrawing);
    canvas.addEventListener('touchend', stopDrawing);
    canvas.addEventListener('touchmove', draw);

    function startDrawing(e) {
        isDrawing = true;
        ctx.beginPath();
        ctx.moveTo(getMousePos(canvas, e).x, getMousePos(canvas, e).y);
        if (e.cancelable) e.preventDefault();
    }

    function stopDrawing() {
        isDrawing = false;
    }

    function draw(e) {
        if (!isDrawing) return;
        ctx.lineTo(getMousePos(canvas, e).x, getMousePos(canvas, e).y);
        ctx.stroke();
        if (e.cancelable) e.preventDefault();
    }

    function getMousePos(canvas, evt) {
        var rect = canvas.getBoundingClientRect();
        var point = evt.touches ? evt.touches[0] : evt;
        return {
            x: point.clientX - rect.left,
            y: point.clientY - rect.top
        };
    }

    document.getElementById('clear-signature').addEventListener('click', function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    document.getElementById('save-signature').addEventListener('click', function() {
        var dataURL = canvas.toDataURL('image/png');
        document.getElementById('firma').value = dataURL;
    });
});

</script>
@endsection
