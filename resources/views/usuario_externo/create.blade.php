@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Asignar Usuario Externo</h4>

            <a href="{{ route('usuario_externos.index') }}" class="btn btn-light btn-sm">
                Volver
            </a>
        </div>

        <div class="card-body">

            <form action="{{ route('usuario_externos.store') }}" method="POST">
                @csrf

                <div class="row">

                    <!-- USUARIO -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Usuario</label>

                        <select name="user_id" class="form-select" required>
                            <option value="">Seleccione un usuario</option>

                            @foreach($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} {{ $user->apellido }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- INSTITUCIÓN -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Institución</label>

                        <select name="idInstitucion" class="form-select" required>
                            <option value="">Seleccione una institución</option>

                            @foreach($instituciones as $institucion)
                                <option value="{{ $institucion->id }}">
                                    {{ $institucion->codigo }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <!-- BOTONES -->
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('usuario_externos.index') }}"
                       class="btn btn-secondary">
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