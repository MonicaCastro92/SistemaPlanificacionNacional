@extends('layouts.app')

@section('content')

<h1>Objetivos Nacionales</h1>

<a href="{{ route('objetivo_nacionales.create') }}" class="btn btn-primary">
    Nuevo Objetivo
</a>

<table class="table mt-3">
    <thead>
        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Eje</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($objetivos as $objetivo)

        <tr>
            <td>{{ $objetivo->codigo }}</td>
            <td>{{ $objetivo->nombre }}</td>
            <td>{{ $objetivo->descripcion }}</td>
            <td>{{ $objetivo->eje->nombre }}</td>

            <td>
                <a href="{{ route('objetivo_nacionales.edit', $objetivo->id) }}"
                   class="btn btn-warning">
                    Editar
                </a>

                <form action="{{ route('objetivo_nacionales.destroy', $objetivo->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Eliminar
                    </button>

                </form>
            </td>
        </tr>

        @endforeach

    </tbody>
</table>

@endsection