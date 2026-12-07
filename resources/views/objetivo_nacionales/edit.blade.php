@extends('layouts.app')

@section('content')

<h1>Editar Objetivo Nacional</h1>

<form action="{{ route('objetivo_nacionales.update', $objetivo->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Código</label>
        <input type="text"
               name="codigo"
               class="form-control"
               value="{{ $objetivo->codigo }}"
               required>
    </div>

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text"
               name="nombre"
               class="form-control"
               value="{{ $objetivo->nombre }}"
               required>
    </div>

    <div class="mb-3">
        <label>Descripción</label>
        <textarea name="descripcion"
                  class="form-control">{{ $objetivo->descripcion }}</textarea>
    </div>

    <div class="mb-3">
        <label>Eje</label>

        <select name="idEje" class="form-control" required>

            <option value="">Seleccione un Eje</option>

            @foreach($ejes as $eje)

                <option value="{{ $eje->id }}"
                    {{ $objetivo->idEje == $eje->id ? 'selected' : '' }}>
                    {{ $eje->nombre }}
                </option>

            @endforeach

        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Actualizar
    </button>

    <a href="{{ route('objetivo_nacionales.index') }}"
       class="btn btn-secondary">
        Cancelar
    </a>

</form>

@endsection