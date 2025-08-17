@extends('layouts.app')
@section('content')
<h2>Agregar Proyecto</h2>
@if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<form action="{{ route('proyectos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Fecha de Inicio:</label>
        <input type="date" name="fecha_inicio" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Estado:</label>
        <input type="text" name="estado" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Responsable:</label>
        <input type="text" name="responsable" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Monto:</label>
        <input type="number" name="monto" class="form-control" required>
    </div>
    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Volver</a>
</form>
@endsection