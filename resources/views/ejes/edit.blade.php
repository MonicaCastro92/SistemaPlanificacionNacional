
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Editar Eje</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('ejes.update', $eje->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Código</label>
                    <input
                        type="text"
                        name="codigo"
                        class="form-control"
                        value="{{ old('codigo', $eje->codigo) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre del Eje</label>
                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        value="{{ old('nombre', $eje->nombre) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="4">{{ old('descripcion', $eje->descripcion) }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('ejes.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Actualizar
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
