@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Observaciones</h2>

        <a href="{{ route('observaciones.create') }}" class="btn btn-primary">
            Nueva observación
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($observaciones->count() > 0)

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Descripción</th>
                        <th>Fecha de registro</th>
                        <th>Plan</th>
                        <th>Autoridad validante</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($observaciones as $observacion)

                        <tr>

                            <td>
                                {{ $observacion->id }}
                            </td>

                            <td>
                                {{ $observacion->descripcion }}
                            </td>

                            <td>
                                {{ $observacion->fechaRegistro->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ $observacion->plan->nombre ?? 'Sin plan' }}
                            </td>

                            <td>
                                {{ $observacion->autoridadValidante->name ?? 'Sin usuario' }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="alert alert-info">
            No existen observaciones registradas.
        </div>

    @endif

</div>

@endsection
