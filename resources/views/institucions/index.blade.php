
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Listado de Instituciones</h4>

            <a href="{{ route('institucions.create') }}" class="btn btn-light btn-sm">
                Nueva Institución
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Subsector</th>
                            <th>Nivel de Gobierno</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($institucions as $institucion)

                        <tr>

                            <td>
                                <strong>{{ $institucion->codigo }}</strong>
                            </td>

                            <td>
                                {{ $institucion->subsector->nombre ?? 'Sin subsector' }}
                            </td>

                            <td>
                                {{ $institucion->nivel_gobierno }}
                            </td>

                            <td>

                                @if($institucion->estado == 'Activo')

                                    <span class="badge bg-success-subtle text-success">
                                        Activo
                                    </span>

                                @else

                                    <span class="badge bg-danger-subtle text-danger">
                                        Inactivo
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('institucions.edit', $institucion->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('institucions.destroy', $institucion->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Eliminar"
                                            onclick="return confirm('¿Está seguro de eliminar esta institución?')">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No existen instituciones registradas.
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
