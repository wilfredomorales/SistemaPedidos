@extends('layouts.layout')
@section('contenido')



<div class="container">
    <h1>Crear Material Adicional</h1>
    <form action="{{ route('materiales.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="form-group">
            <label>UNIDAD</label>
            <input type="text" name="unidad" class="form-control" required>
        </div>
        <div class="form-group">
            <label>MONTO</label>
            <input type="number" name="monto" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Crear</button>
    </form>
</div>

@endsection
