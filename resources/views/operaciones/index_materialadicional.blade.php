@extends('layouts.layout')
@section('contenido')

<br>
<div class="card">
<div class="card-body">
    <h1>Materiales Adicionales</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session('materialesCreados'))
        <div class="alert alert-success mt-3">
            <h4><i class="fas fa-check-circle"></i> Materiales adicionales creados:</h4>
            <ul class="list-group">
                @foreach(session('materialesCreados') as $material)
                    <li>
                        <strong>Código:</strong> {{ $material['codigo'] }} <br>
                        <strong>Nombre:</strong> {{ $material['nombre'] }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

<br>
    <a href="{{ route('materiales.create') }}" class="btn btn-primary">Crear Material</a>
    <!-- Botón para cargar materiales desde un archivo Excel -->
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalUploadExcel">Cargar Materiales</button>

        
    <table id="example1" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>UNIDAD</th>
                <th>MONTO</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materiales as $material)
			<tr>
			    <td>{{ $material->id }}</td>
			    <td>{{ $material->nombre }}</td>
			    <td>{{ $material->unidad }}</td>
			    <td>{{ $material->monto }}</td>
			    <td>
			        <a href="{{ route('materiales.edit', $material->id) }}" class="btn btn-warning">Editar</a>
			        <form action="{{ route('materiales.destroy', $material->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(this);">
			            @csrf
			            @method('DELETE')
			            <button class="btn btn-danger" type="submit">Eliminar</button>
			        </form>
			    </td>
			</tr>
			@endforeach

        </tbody>
    </table>
</div>
</div>

<!-- Modal para subir el archivo Excel -->
<div class="modal fade" id="modalUploadExcel" tabindex="-1" role="dialog" aria-labelledby="modalUploadExcelLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('materiales.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUploadExcelLabel">Cargar Materiales desde Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="file">Subir archivo Excel:</label>
                        <input type="file" class="form-control" name="file" accept=".xlsx, .xls" required>
                    </div>
                    <small class="form-text text-muted mb-3">
                        Columnas en este orden (encabezados en la primera fila): <strong>codigo, articulo, unidad, costo</strong>.
                        Obligatorios: codigo y costo.
                    </small>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="mes_importacion">Mes de vigencia</label>
                            <select name="mes" id="mes_importacion" class="form-control" required>
                                @foreach ($meses as $numero => $nombreMes)
                                    <option value="{{ $numero }}" {{ old('mes', $mesActual) == $numero ? 'selected' : '' }}>
                                        {{ $nombreMes }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="anio_importacion">Año de vigencia</label>
                            <input type="number" name="anio" id="anio_importacion" class="form-control"
                                   min="1900" max="2100" value="{{ old('anio', $anioActual) }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Cargar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
<script>
    function confirmDelete(form) {
        return confirm('¿Está seguro de que desea eliminar este material?');
    }
</script>

