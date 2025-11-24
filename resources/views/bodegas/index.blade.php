@extends('layout')

@section('title', 'Listado de Bodegas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Bodegas</h1>
    <a href="{{ route('bodegas.create') }}" class="btn btn-primary">Agregar Bodega</a>
</div>

<form method="GET" action="{{ route('bodegas.index') }}" class="mb-3">
    <div class="row g-2">
        <div class="col-auto">
            <select name="estado" class="form-select" onchange="this.form.submit()">
                <option value="todos" {{ request('estado') == 'todos' ? 'selected' : '' }}>Todos</option>
                <option value="Activada" {{ request('estado') == 'Activada' ? 'selected' : '' }}>Activadas</option>
                <option value="Desactivada" {{ request('estado') == 'Desactivada' ? 'selected' : '' }}>Desactivadas</option>
            </select>
        </div>
    </div>
</form>

<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Dotación</th>
            <th>Encargados</th>
            <th>Creación</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bodegas as $bodega)
        <!-- MoDal -->
        <div class="modal fade" id="deleteModal{{ $bodega->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $bodega->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="deleteModalLabel{{ $bodega->id }}">Eliminar Bodega</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                    ¿Está seguro que desea eliminar la bodega <strong>{{ $bodega->nombre }}</strong>? Esta acción no se puede deshacer.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <form method="POST" action="{{ route('bodegas.destroy', $bodega) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fin MoDal -->
         
        <tr>
            <td>{{ $bodega->codigo }}</td>
            <td>{{ $bodega->nombre }}</td>
            <td>{{ $bodega->direccion }}</td>
            <td>{{ $bodega->dotacion }}</td>
            <td>
                @foreach($bodega->encargados as $enc)
                    {{ $enc->nombre }} {{ $enc->apellido1 }}<br>
                @endforeach
            </td>
            <td>{{ $bodega->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $bodega->estado }}</td>
            <td class="d-flex gap-2">
                <a href="{{ route('bodegas.edit', $bodega) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('bodegas.destroy', $bodega) }}">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $bodega->id }}">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@if(session('success'))
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-success">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Éxito</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        {{ session('success') }}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>
@endif
@endsection