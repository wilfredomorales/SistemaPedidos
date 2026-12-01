@extends('layouts.layout')
@section('contenido')

<br>
<div class="card">
<div class="card-body">
    <h1>UTENSILIOS</h1>

    @if(session('utensiliosCreados'))
        <div class="alert alert-success">
            <h4><i class="fas fa-check-circle"></i> Nuevos utensilios creados:</h4>
            <ul class="list-group">
                @foreach(session('utensiliosCreados') as $utensilio)
                    <li>{{ $utensilio }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="{{ route('utensilios.create') }}" class="btn btn-primary">Crear Utensilio</a>

    <!-- Botón para cargar materiales desde un archivo Excel -->
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalUploadExcel">Cargar Utensilios</button>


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
            @foreach ($utensilios as $utensilio)
			<tr>
			    <td>{{ $utensilio->id }}</td>
			    <td>{{ $utensilio->nombre }}</td>
			    <td>{{ $utensilio->unidad }}</td>
			    <td>{{ $utensilio->monto }}</td>
			    <td>
			        <a href="{{ route('utensilios.edit', $utensilio->id) }}" class="btn btn-warning">Editar</a>
			        <form action="{{ route('utensilios.destroy', $utensilio->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(this);">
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
            <form action="{{ route('utensilios.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUploadExcelLabel">Cargar Utensilios desde Excel</h5>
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
                        Columnas en este orden (encabezados en la primera fila): <strong>nombre, unidad, monto</strong>.
                        nombre es obligatorio.
                    </small>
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

