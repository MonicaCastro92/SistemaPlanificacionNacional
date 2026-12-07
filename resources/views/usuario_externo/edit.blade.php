@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Editar Usuario Externo</h4>

            <a href="{{ route('usuario_externos.index') }}" class="btn btn-light btn-sm">
                Volver
            </a>
        </div>

        <div class="card-body">

            <form action="{{ route('usuario_externos.update', $usuarioExterno->idUsuarioExterno) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <!-- USUARIO -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Usuario</label>

                        <select name="user_id" class="form-select" required>

                            @foreach($users as $user)

                                <option value="{{ $user->id }}"
                                    {{ $usuarioExterno->user_id == $user->id ? 'selected' : '' }}>

                                    {{ $user->name }} {{ $user->apellido }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- INSTITUCIÓN -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Institución</label>

                        <select name="idInstitucion" class="form-select" required>

                            @foreach($instituciones as $institucion)

                                <option value="{{ $institucion->id }}"
                                    {{ $usuarioExterno->idInstitucion == $institucion->id ? 'selected' : '' }}>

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
                        Actualizar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection