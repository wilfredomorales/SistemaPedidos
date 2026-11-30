@extends('layouts.layout')
@section('contenido')
<div class="container">
    <h1>Editar Material Adicional</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('materiales.update', $material->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $material->nombre }}">
        </div>
        <div class="form-group">
            <label>Unidad</label>
            <input type="text" name="unidad" class="form-control" value="{{ $material->unidad }}">
        </div>
        <div class="form-group">
            <label>Monto</label>
            <input type="number" name="monto" class="form-control" min="0" step="any"
                   value="{{ old('monto', $material->monto) }}" required>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="mes">Mes de vigencia</label>
                <select name="mes" id="mes" class="form-control" required>
                    @foreach ($meses as $numero => $nombreMes)
                        <option value="{{ $numero }}" {{ old('mes', $mesActual) == $numero ? 'selected' : '' }}>
                            {{ $nombreMes }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="anio">Año de vigencia</label>
                <input type="number" name="anio" id="anio" class="form-control" min="1900" max="2100"
                       value="{{ old('anio', $anioActual) }}" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>

@endsection
