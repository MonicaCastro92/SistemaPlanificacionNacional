@extends('layouts.app')

@section('content')

<style>
    body {
        background-image: url('/img/fondo.png');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    .contenido {
        background: rgba(255, 255, 255, 0.85);
        padding: 30px;
        border-radius: 12px;
    }

    .menu-card {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 140px;
        border-radius: 12px;
        font-size: 20px;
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
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }
</style>

<div class="container-fluid">

    <div class="container mt-4 contenido">

        <h2 class="mb-4">
            Panel de Usuario Externo
        </h2>

        <p class="mb-4">
            Bienvenido al Sistema de Planificación Nacional.
        </p>

        <div class="menu-grid">

            <a href="{{ route('plans.create') }}"
               class="menu-card bg-success">
                Registrar Plan
            </a>

            <a href="{{ route('plans.index') }}"
               class="menu-card bg-primary">
                Mis Planes
            </a>

            <a href="#"
               class="menu-card bg-warning text-dark">
                Reportes
            </a>

        </div>

    </div>

</div>

@endsection