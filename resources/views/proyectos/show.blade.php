@extends('layouts.app')
@section('content')
<h2>Detalle Proyecto</h2>
<ul class="list-group">
    <li class="list-group-item"><b>ID:</b> {{ $proyecto->id }}</li>
    <li class="list-group-item"><b>Nombre:</b> {{ $proyecto->nombre }}</li>
    <li class="list-group-item"><b>Fecha Inicio:</b> {{ $proyecto->fecha_inicio }}</li>
    <li class="list-group-item"><b>Estado:</b> {{ $proyecto->estado }}</li>
    <li class="list-group-item"><b>Responsable:</b> {{ $proyecto->responsable }}</li>
    <li class="list-group-item"><b>Monto:</b> ${{ number_format($proyecto->monto, 0, ',', '.') }}</li>
</ul>
<a href="{{ route('proyectos.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection
