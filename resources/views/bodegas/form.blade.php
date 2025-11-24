@php $isEdit = isset($bodega); @endphp

<form method="POST" action="{{ $isEdit ? route('bodegas.update', $bodega) : route('bodegas.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-3">
        <label for="codigo" class="form-label">Código</label>
        <input type="text" class="form-control" id="codigo" name="codigo" 
            value="{{ old('codigo', $bodega->codigo ?? '') }}" maxlength="5" {{ $isEdit ? 'readonly' : '' }} required>
        @error('codigo') 
            <div class="text-danger">{{ $message }}</div> 
        @enderror
    </div>

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" 
            value="{{ old('nombre', $bodega->nombre ?? '') }}" maxlength="100" required>
        @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="direccion" class="form-label">Dirección</label>
        <input type="text" class="form-control" id="direccion" name="direccion" 
            value="{{ old('direccion', $bodega->direccion ?? '') }}" maxlength="150" required>
        @error('direccion') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="dotacion" class="form-label">Dotación</label>
        <input type="number" class="form-control" id="dotacion" name="dotacion" 
            value="{{ old('dotacion', $bodega->dotacion ?? '') }}" min="1" required>
        @error('dotacion') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select name="estado" id="estado" class="form-select" required>
            <option value="Activada" {{ old('estado', $bodega->estado ?? 'Activada') == 'Activada' ? 'selected' : '' }}>Activada</option>
            <option value="Desactivada" {{ old('estado', $bodega->estado ?? '') == 'Desactivada' ? 'selected' : '' }}>Desactivada</option>
        </select>
        @error('estado') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="encargados" class="form-label">Encargados</label>
        <select name="encargados[]" id="encargados" class="form-select" multiple>
            @foreach($encargados as $enc)
                <option value="{{ $enc->id }}"
                    @if(isset($bodega) && $bodega->encargados->contains($enc->id)) selected
                    @elseif(is_array(old('encargados')) && in_array($enc->id, old('encargados'))) selected
                    @endif
                >
                    {{ $enc->nombre }} {{ $enc->apellido1 }} {{ $enc->apellido2 }}
                </option>
            @endforeach
        </select>
        @error('encargados') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">{{ $isEdit ? 'Actualizar' : 'Crear' }}</button>
        <a href="{{ route('bodegas.index') }}" class="btn btn-secondary">Cancelar</a>
    </div>
</form>