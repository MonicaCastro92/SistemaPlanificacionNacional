@extends('layouts.app')

@section('content')
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<style>
    /* FONDO GENERAL */
    body {
        background-image: url('/img/fondo.png');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    /* CONTENEDOR CON TRANSPARENCIA */
    .contenido {
        background: rgba(255, 255, 255, 0.85);
        padding: 20px;
        border-radius: 12px;
    }

    /* BOTONES DEL MENÚ */
    .menu-card {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 120px;
        border-radius: 12px;
        font-size: 18px;
        font-weight: 600;
        text-decoration: none;
        color: white;
        transition: 0.2s ease-in-out;
    }

    .menu-card:hover {
        transform: scale(1.05);
        opacity: 0.9;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
    }
</style>

<div class="container-fluid">

```
<div class="container mt-4 contenido">

   <!-- MENÚ -->
<div class="menu-grid mb-4">

    @if(auth()->check() && auth()->user()->role->nombre === 'Técnico Planificador SNP')

        <a href="{{ route('plans.index') }}" class="menu-card bg-success">
            Planes
        </a>

    @else

        <a href="{{ route('roles.index') }}" class="menu-card bg-dark">
            Roles
        </a>

        <a href="{{ route('users.index') }}" class="menu-card bg-primary">
            Usuarios
        </a>

        <a href="{{ route('usuario_externos.index') }}" class="menu-card bg-info">
            Usuarios Externos
        </a>

        <a href="{{ route('plans.index') }}" class="menu-card bg-success">
            Planes
        </a>

        <a href="{{ route('ejes.index') }}" class="menu-card bg-primary">
            Ejes
        </a>

        <a href="{{ route('institucions.index') }}" class="menu-card bg-success">
            Instituciones
        </a>

        <a href="#" class="menu-card bg-success">
            Indicadores
        </a>

        <a href="#" class="menu-card bg-warning text-dark">
            ODS
        </a>

        <a href="#" class="menu-card bg-danger">
            Auditoría
        </a>

    @endif

</div>

</div>

</div>

@endsection
