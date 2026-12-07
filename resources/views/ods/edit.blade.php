@extends('layouts.app')

@section('content')

<h1>Editar ODS</h1>

<form action="{{ route('ods.update', $ods->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Número</label>

        <input type="number"
               name="numero"
               class="form-control"
               value="{{ $ods->numero }}"
               required>
    </div>

    <div class="mb-3">
        <label>Nombre</label>

        <input type="text"
               name="nombre"
               class="form-control"
               value="{{ $ods->nombre }}"
               required>
    </div>

    <div class="mb-3">
        <label>Descripción</label>

        <textarea name="descripcion"
                  class="form-control">{{ $ods->descripcion }}</textarea>
    </div>

    <div class="mb-3">
        <label>Objetivo Nacional</label>

        <select name="idObjetivoNacional"
                class="form-control"
                required>

            <option value="">Seleccione un Objetivo Nacional</option>

            @foreach($objetivos as $objetivo)

                <option value="{{ $objetivo->id }}"
                    {{ $ods->idObjetivoNacional == $objetivo->id ? 'selected' : '' }}>

                    {{ $objetivo->codigo }} - {{ $objetivo->nombre }}

                </option>

            @endforeach

        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Actualizar
    </button>

    <a href="{{ route('ods.index') }}"
       class="btn btn-secondary">
        Cancelar
    </a>

</form>

@endsection