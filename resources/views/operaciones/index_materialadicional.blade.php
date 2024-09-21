@extends('layouts.layout')
@section('contenido')

<br>
<div class="card">
<div class="card-body">
    <h1>Materiales Adicionales</h1>
    <a href="{{ route('materiales.create') }}" class="btn btn-primary">Crear Material</a>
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


@endsection
<script>
    function confirmDelete(form) {
        return confirm('¿Está seguro de que desea eliminar este material?');
    }
</script>

