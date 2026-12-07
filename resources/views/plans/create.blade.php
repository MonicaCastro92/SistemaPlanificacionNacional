@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Crear Plan</h4>

            <a href="{{ route('plans.index') }}" class="btn btn-light btn-sm">
                Volver
            </a>
        </div>

        <div class="card-body">

            <form action="{{ route('plans.store') }}" method="POST">
                @csrf

                <div class="row">

                    <!-- NOMBRE -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <!-- CÓDIGO -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Código del Plan</label>
                        <input type="text" name="id_plan" class="form-control" required>
                    </div>

                    

                    <!-- FECHA INICIO -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" class="form-control" required>
                    </div>

                    <!-- FECHA FIN -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha Fin</label>
                        <input type="date" name="fecha_fin" class="form-control">
                    </div>
                    <!-- EJE -->
<div class="col-md-6 mb-3">
    <label class="form-label">Eje</label>

    <select name="idEje" class="form-select" required>
        <option value="">Seleccione un eje</option>

        @foreach($ejes as $eje)
            <option value="{{ $eje->id }}">
                {{ $eje->nombre }}
            </option>
        @endforeach
    </select>
</div>

<!-- OBJETIVO NACIONAL -->
<div class="col-md-6 mb-3">
    <label class="form-label">Objetivo Nacional</label>

    <select name="idObjetivoNacional" class="form-select" required>
        <option value="">Seleccione un objetivo</option>

        @foreach($objetivos as $objetivo)
            <option value="{{ $objetivo->id }}">
                {{ $objetivo->nombre }}
            </option>
        @endforeach
    </select>
</div>

<!-- ODS -->
<div class="col-md-6 mb-3">
    <label class="form-label">ODS</label>

    <select name="idODS" class="form-select" required>
        <option value="">Seleccione un ODS</option>

        @foreach($ods as $item)
            <option value="{{ $item->id }}">
                {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>
                    

                </div>

                <!-- BOTONES -->
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('plans.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-success">
                        Guardar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection