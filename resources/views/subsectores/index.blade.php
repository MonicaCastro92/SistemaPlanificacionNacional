@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Listado de Subsectores</h4>

            <a href="{{ route('subsectores.create') }}" class="btn btn-light btn-sm">
                Nuevo Subsector
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Subsector</th>
                            <th>Macro Sector</th>
                            <th>Sector</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($subsectores as $subsector)

                            <tr>
                                <td>{{ $subsector->codigo }}</td>
                                <td>{{ $subsector->nombre }}</td>
                                <td>{{ $subsector->macrosector }}</td>
                                <td>{{ $subsector->sector }}</td>

                                <td>

                                    <a href="{{ route('subsectores.edit', $subsector->idSubsector) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('subsectores.destroy', $subsector->idSubsector) }}"
                                          method="POST"
                                          style="display:inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('¿Está seguro de eliminar este subsector?')">
                                            Eliminar
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    No existen subsectores registrados.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@endsection

