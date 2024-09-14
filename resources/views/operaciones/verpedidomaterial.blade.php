@extends('layouts.layout')
@section('contenido')
        <br>
        <div class="row">
          <div class="col-12">
            
            <div class="card">
              <div class="container mt-5">
              <h2 class="mb-4">Detalles del Pedido</h2>
               <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nombre Sucursal:</strong> {{ $pedido->nombreSucursal }}
                    </div>
                    <div class="col-md-6">
                        <strong>Fecha de Creación:</strong> {{ $pedido->fecha }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nombre Supervisora:</strong> {{ $pedido->nombreSupervisora }}
                    </div>
                    <div class="col-md-6">
                        <strong>Mes:</strong> {{ $pedido->mes }}
                    </div>
                </div>

              <div class="section-title">Insumos</div>
              <table class="table table-bordered table-striped">
                  <thead>
                      <tr>
                          <th>Nº</th>
                          <th>Articulo</th>
                          <th>Cantidad</th>
                          <th>Unidad</th>
                          <th>Pedido</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($pedido->insumos as $index => $insumo)
                      <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $insumo->articulo }}</td>
                          <td>{{ $insumo->cantidad }}</td>
                          <td>{{ $insumo->unidad }}</td>
                          <td></td>
                      </tr>
                      @endforeach
                  </tbody>
              </table>
              <div class="mb-3">
                  <strong>Firma:</strong> {{ $pedido->firma }}
              </div>
              <div class="mb-3">
                  <strong>Fecha:</strong> {{ $pedido->fecha }}
              </div>
          </div>
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      
 @endsection