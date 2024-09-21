@extends('layouts.layout')
@section('contenido')

<br>
<div class="card">
<div class="card-body">
    <h1>UTENSILIOS</h1>
    <a href="{{ route('utensilios.create') }}" class="btn btn-primary">Crear Utensilio</a>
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


@endsection
<script>
    function confirmDelete(form) {
        return confirm('¿Está seguro de que desea eliminar este material?');
    }
</script>

