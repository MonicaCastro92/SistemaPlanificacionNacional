
@extends('layouts.app')

@section('content')

<style>
    .subsector-formulario {
        max-width: 1050px;
        margin: 25px auto;
    }

    .subsector-formulario .card-body {
        padding: 22px 28px;
    }

    .subsector-formulario .form-label {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 5px;
    }

    .subsector-formulario .form-control {
        height: 38px;
        font-size: 14px;
    }

    .subsector-formulario .acciones {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #eee;
    }
</style>

<div class="container-fluid">
    <div class="subsector-formulario">
        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Crear Subsector</h5>

                <a href="{{ route('subsectores.index') }}" class="btn btn-light btn-sm">
                    Volver
                </a>
            </div>

            <div class="card-body">

                <form action="{{ route('subsectores.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Código</label>
                            <input type="text"
                                name="codigo"
                                class="form-control"
                                value="{{ old('codigo') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subsector</label>
                            <input type="text"
                                name="nombre"
                                class="form-control"
                                value="{{ old('nombre') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Macrosector</label>
                            <input type="text"
                                name="macrosector"
                                class="form-control"
                                value="{{ old('macrosector') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sector</label>
                            <input type="text"
                                name="sector"
                                class="form-control"
                                value="{{ old('sector') }}"
                                required>
                        </div>

                    </div>

                    <div class="acciones d-flex justify-content-end gap-2">

                        <a href="{{ route('subsectores.index') }}" class="btn btn-secondary btn-sm">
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
