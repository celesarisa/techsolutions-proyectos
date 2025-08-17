@extends('layouts.app')
@section('content')
<h2>Editar Proyecto</h2>
@if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<form action="{{ route('proyectos.update', $proyecto->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="{{ $proyecto->nombre }}" required>
    </div>
    <div class="mb-3">
        <label>Fecha de Inicio:</label>
        <input type="date" name="fecha_inicio" class="form-control" value="{{ $proyecto->fecha_inicio }}" required>
    </div>
    <div class="mb-3">
        <label>Estado:</label>
        <input type="text" name="estado" class="form-control" value="{{ $proyecto->estado }}" required>
    </div>
    <div class="mb-3">
        <label>Responsable:</label>
        <input type="text" name="responsable" class="form-control" value="{{ $proyecto->responsable }}" required>
    </div>
    <div class="mb-3">
        <label>Monto:</label>
        <input type="number" name="monto" class="form-control" value="{{ $proyecto->monto }}" required>
    </div>
    <button class="btn btn-success">Actualizar</button>
    <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Volver</a>
</form>
@endsection
