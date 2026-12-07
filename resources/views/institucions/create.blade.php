
@extends('layouts.app')

@section('content')

<style>
    .institucion-formulario {
        max-width: 1050px;
        margin: 25px auto;
    }

    .institucion-formulario .card-body {
        padding: 22px 28px;
    }

    .institucion-formulario .form-label {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 5px;
    }

    .institucion-formulario .form-control,
    .institucion-formulario .form-select {
        height: 38px;
        font-size: 14px;
    }

    .institucion-formulario .acciones {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #eee;
    }
</style>

<div class="container-fluid">
    <div class="institucion-formulario">
        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Crear Institución</h5>

                <a href="{{ route('institucions.index') }}" class="btn btn-light btn-sm">
                    Volver
                </a>
            </div>

            <div class="card-body">

                <form action="{{ route('institucions.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Código</label>
                            <input type="text" name="codigo"
                                class="form-control"
                                value="{{ old('codigo') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subsector</label>

                            <select name="idSubsector" class="form-select" required>
                                <option value="">Seleccione un subsector</option>

                                @foreach($subsectores as $subsector)
                                    <option value="{{ $subsector->idSubsector }}"
                                        {{ old('idSubsector') == $subsector->idSubsector ? 'selected' : '' }}>
                                        {{ $subsector->codigo }} - {{ $subsector->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nivel de Gobierno</label>
                            <input type="text" name="nivel_gobierno"
                                class="form-control"
                                value="{{ old('nivel_gobierno') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>

                            <select name="estado" class="form-select" required>
                                <option value="Activo" {{ old('estado') == 'Activo' ? 'selected' : '' }}>
                                    Activo
                                </option>
                                <option value="Inactivo" {{ old('estado') == 'Inactivo' ? 'selected' : '' }}>
                                    Inactivo
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="acciones d-flex justify-content-end gap-2">

                        <a href="{{ route('institucions.index') }}" class="btn btn-secondary btn-sm">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-success btn-sm">
                            Guardar
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection