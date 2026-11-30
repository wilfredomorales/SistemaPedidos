@extends('layouts.layout')

@section('contenido')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Informe final análisis</h1>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('reportes.informefinalcargar') }}" class="mb-4">
            @csrf
            <div class="form-row align-items-end">
                <div class="form-group col-md-3">
                    <label for="mes">Mes</label>
                    <select name="mes" id="mes" class="form-control" required>
                        @foreach ($meses as $numero => $nombreMes)
                            <option value="{{ $numero }}" {{ old('mes', $mesSeleccionado) == $numero ? 'selected' : '' }}>
                                {{ $nombreMes }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="año">Año</label>
                    <input type="number" name="año" id="año" class="form-control" min="1900" max="2100"
                           value="{{ old('año', $anio) }}" required>
                </div>
                <div class="form-group col-md-3">
                    <button type="submit" class="btn btn-primary">Generar informe</button>
                </div>
            </div>
        </form>

        @if ($informeGenerado)
            <p class="text-muted">Período: {{ $periodo }}</p>
            <form method="POST" action="{{ route('reportes.informefinal.exportar') }}" class="mb-4">
                @csrf
                <input type="hidden" name="mes" value="{{ $mesSeleccionado }}">
                <input type="hidden" name="año" value="{{ $anio }}">
                <button type="submit" class="btn btn-success">Exportar tablas a Excel</button>
            </form>
            <div class="alert alert-info">
                Se consideran pedidos cerrados. Pedido se calcula como PEDIDO (pedidoextra) por precio unitario del insumo.
                Material adicional se calcula como cantidad por precio unitario; no incluye utensilios.
            </div>

            <h2 class="h4 mt-4">Resumen por contrato</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>CONTRATO</th>
                            <th>PEDIDO</th>
                            <th>ADICIONAL</th>
                            <th>PEDIDO TOTAL</th>
                            <th>PRESUPUESTO</th>
                            <th>REVISIÓN</th>
                            <th>MONTO DIFERENCIA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($resumen as $fila)
                            <tr>
                                <td>{{ $fila->contrato }}</td>
                                <td>{{ number_format((float) $fila->pedido, 4, '.', ',') }}</td>
                                <td>{{ number_format((float) $fila->adicional, 4, '.', ',') }}</td>
                                <td>{{ number_format((float) $fila->pedido_total, 4, '.', ',') }}</td>
                                <td>{{ number_format((float) $fila->presupuesto, 4, '.', ',') }}</td>
                                <td class="{{ $fila->excedido ? 'table-danger font-weight-bold' : '' }}">
                                    {{ $fila->excedido ? 'Se pasó del presupuesto' : 'Dentro del presupuesto' }}
                                </td>
                                <td class="{{ $fila->excedido ? 'text-danger font-weight-bold' : '' }}">
                                    {{ number_format((float) $fila->monto_diferencia, 4, '.', ',') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay contratos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h2 class="h4 mt-5">Detalle de pedido de material</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>CONTRATO</th>
                            <th>PRODUCTO</th>
                            <th>CANTIDAD</th>
                            <th>PEDIDO</th>
                            <th>OBSERVACIONES</th>
                            <th>PRECIO UNITARIO</th>
                            <th>COSTO TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pedidoMaterial as $detalle)
                            <tr>
                                <td>{{ $detalle->contrato }}</td>
                                <td>{{ $detalle->producto }}</td>
                                <td>{{ $detalle->cantidad ?? 0 }}</td>
                                <td>{{ $detalle->pedidoextra ?? 0 }}</td>
                                <td>{{ $detalle->observacion ?: '-' }}</td>
                                <td>{{ number_format((float) $detalle->precio_unitario, 4, '.', ',') }}</td>
                                <td>{{ number_format((float) $detalle->costo_total, 4, '.', ',') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay pedidos de material para este período.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h2 class="h4 mt-5">Detalle de material adicional (sin utensilios)</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>CONTRATO</th>
                            <th>PRODUCTO</th>
                            <th>CANTIDAD</th>
                            <th>OBSERVACIONES</th>
                            <th>PRECIO UNITARIO</th>
                            <th>COSTO TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($materialesAdicionales as $detalle)
                            <tr>
                                <td>{{ $detalle->contrato }}</td>
                                <td>{{ $detalle->producto ?: 'Material no disponible' }}</td>
                                <td>{{ $detalle->cantidad ?? 0 }}</td>
                                <td>{{ $detalle->observacion ?: '-' }}</td>
                                <td>{{ number_format((float) $detalle->precio_unitario, 4, '.', ',') }}</td>
                                <td>{{ number_format((float) $detalle->costo_total, 4, '.', ',') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay materiales adicionales para este período.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">Selecciona un mes y un año para generar el informe.</p>
        @endif
    </div>
</div>
@endsection
