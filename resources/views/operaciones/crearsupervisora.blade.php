@extends('layouts.layout')
@section('contenido')
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
          <h1>Crear Nueva Supervisora</h1>
          <form action="{{ route('supervisoras.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                  <label for="nombre">Nombre</label>
                  <input type="text" name="nombre" class="form-control" id="nombre" required>
              </div>
              <div class="form-group">
                  <label for="direccion">Dirección</label>
                  <input type="text" name="direccion" class="form-control" id="direccion" required>
              </div>
              <div class="form-group">
                  <label for="telefono">Teléfono</label>
                  <input type="text" name="telefono" class="form-control" id="telefono" required>
              </div>
              <div class="form-group">
                  <label for="ci">C.I.</label>
                  <input type="text" name="ci" class="form-control" id="ci" required>
              </div>
              <div class="form-group">
                  <label for="foto">Foto</label>
                  <input type="file" name="foto" class="form-control-file" id="foto">
              </div>
              <button type="submit" class="btn btn-primary">Crear</button>
          </form>
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  @endsection