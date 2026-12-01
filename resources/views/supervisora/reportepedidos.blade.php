@extends('layouts.layout2')
@section('contenido')
<br>
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Generar Reporte de Pedidos</h5>
        </div>
        <div class="card-body">

    <form action="{{ route('supervisora.reportesupervisora') }}" method="GET">
        @csrf
        <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="fecha_inicio" class="font-weight-bold">Fecha de Inicio:</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="fecha_fin" class="font-weight-bold">Fecha de Fin:</label>
                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-file-pdf"></i> Generar
                        </button>
                    </div>
                </div>
    </form>
</div>

@if(isset($pedidos))
    <br>
    <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Resultados del Reporte</h5>
            </div>
    <div class="card-body">
                <div class="table-responsive supervisora-table-wrap">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">SUCURSAL</th>
                                <th scope="col">SUPERVISOR</th>
                                <th scope="col">MES</th>
                                <th scope="col">FECHA</th>
                                <th scope="col">ESTADO</th>
                                <th scope="col">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pedidos as $pedido)
                                <tr>
                                    <th scope="row">{{ $pedido->id }}</th>
                                    <td>{{ $pedido->nombreSucursal }}</td>
                                    <td>{{ $pedido->nombreSupervisora }}</td>
                                    <td>{{ $pedido->mes }}</td>
                                    <td>{{ $pedido->fecha }}</td>
                                    <td>{{ $pedido->estado}}</td>
                                    <td>
                                        <a href="{{route('pedido.descargar.pdf', $pedido->id)}}" class="btn btn-sm btn-warning" title="Descargar">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No hay pedidos en este rango de fechas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
@endif

@endsection