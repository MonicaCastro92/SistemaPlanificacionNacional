@extends('layouts.app')

@section('content')

<h1>ODS</h1>

<a href="{{ route('ods.create') }}" class="btn btn-primary">
    Nuevo ODS
</a>

<table class="table mt-3">
    <thead>
        <tr>
            <th>Número</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Objetivo Nacional</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($ods as $od)

        <tr>
            <td>{{ $od->numero }}</td>

            <td>{{ $od->nombre }}</td>

            <td>{{ $od->descripcion }}</td>

            <td>
                {{ $od->objetivoNacional->nombre }}
            </td>

            <td>

                <a href="{{ route('ods.edit', $od->id) }}"
                   class="btn btn-warning">
                    Editar
                </a>

                <form action="{{ route('ods.destroy', $od->id) }}"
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