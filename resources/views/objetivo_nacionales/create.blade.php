@extends('layouts.app')

@section('content')

<h1>Crear Objetivo Nacional</h1>

<form action="{{ route('objetivo_nacionales.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Código</label>
        <input type="text" name="codigo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Eje</label>

        <select name="idEje" class="form-control" required>

            <option value="">Seleccione un Eje</option>

            @foreach($ejes as $eje)
                <option value="{{ $eje->id }}">
                    {{ $eje->nombre }}
                </option>
            @endforeach

        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Guardar
    </button>

    <a href="{{ route('objetivo_nacionales.index') }}" class="btn btn-secondary">
        Cancelar
    </a>

</form>

@endsection