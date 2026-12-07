@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Registrar Observación</h2>

    <form action="{{ route('observaciones.store') }}" method="POST">

        @csrf

        {{-- Descripción --}}
        <div class="mb-3">
            <label for="descripcion" class="form-label">
                Descripción
            </label>

            <textarea
                name="descripcion"
                id="descripcion"
                class="form-control"
                rows="5"
                required
            >{{ old('descripcion') }}</textarea>

            @error('descripcion')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Fecha automática --}}
        <div class="mb-3">
            <label class="form-label">
                Fecha de registro
            </label>

            <input
                type="text"
                class="form-control"
                value="{{ now()->format('d/m/Y H:i') }}"
                readonly
            >
        </div>

        {{-- Plan opcional --}}
        <div class="mb-3">
    <label for="id_plan" class="form-label">
        Plan
    </label>

    <select
        name="id_plan"
        id="id_plan"
        class="form-select"
    >
        <option value="">Sin plan</option>

        @foreach($planes as $plan)
            <option value="{{ $plan->id }}">
                {{ $plan->nombre }}
            </option>
        @endforeach
    </select>

    @error('id_plan')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

        <button type="submit" class="btn btn-primary">
            Registrar observación
        </button>

        <a href="{{ route('observaciones.index') }}"
           class="btn btn-secondary">
            Cancelar
        </a>

    </form>

</div>

@endsection
