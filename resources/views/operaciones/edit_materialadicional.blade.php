@extends('layouts.layout')
@section('contenido')
<div class="container">
    <h1>Editar Material Adicional</h1>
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
            <input type="number" name="monto" class="form-control" value="{{ $material->monto }}">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>

@endsection
