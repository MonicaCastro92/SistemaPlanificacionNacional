@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow-sm">

    <div class="card-header bg-warning">
        <h4 class="mb-0">Editar Institución</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('institucions.update', $institucion->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Código</label>

                <input
                    type="text"
                    name="codigo"
                    value="{{ $institucion->codigo }}"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Subsector</label>

                <select name="idSubsector"
                        class="form-select"
                        required>

                    <option value="">Seleccione un subsector</option>

                    @foreach($subsectores as $subsector)

                        <option value="{{ $subsector->idSubsector }}"
                            {{ $institucion->idSubsector == $subsector->idSubsector ? 'selected' : '' }}>

                            {{ $subsector->codigo }} - {{ $subsector->nombre }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nivel de Gobierno</label>

                <input
                    type="text"
                    name="nivel_gobierno"
                    value="{{ $institucion->nivel_gobierno }}"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>

                <select
                    name="estado"
                    class="form-select"
                    required
                >

                    <option value="Activo"
                        {{ $institucion->estado == 'Activo' ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="Inactivo"
                        {{ $institucion->estado == 'Inactivo' ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>
            </div>

            <div class="d-flex justify-content-between mt-4">

                <a href="{{ route('institucions.index') }}"
                   class="btn btn-secondary">
                    Volver
                </a>

                <button type="submit"
                        class="btn btn-success">
                    Actualizar
                </button>

            </div>

        </form>

    </div>

</div>
</div>

@endsection
