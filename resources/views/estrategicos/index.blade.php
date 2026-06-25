@extends('layouts.app')

@section('titulo', 'Procesos Estrategicos')

@section('contenido')
<style>
:root {
    --ds-heading: #191c1e;
    --ds-body: #43474f;
    --ds-muted: #737780;
    --ds-accent: #00326b;
}
.bg {
    position: fixed;
    inset: 0;
    z-index: -2;
    background:
        linear-gradient(180deg, rgba(6, 11, 28, .70), rgba(6, 11, 28, .55)),
        url('/images/bg-dashboard.jpg') center/cover no-repeat;
}
.wrap {
    max-width: 800px;
    margin: 50px auto;
    padding: 0 14px;
}
.menu-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    border-radius: 14px;
    font-weight: 800;
    text-decoration: none;
    color: var(--ds-body);
    background: rgba(0, 50, 107, 0.06);
    border: 1px solid rgba(0, 50, 107, 0.15);
    transition: .2s;
}
.menu-link:hover {
    background: var(--ds-accent);
    color: #fff;
    transform: translateY(-2px);
}
</style>

<div class="bg"></div>

<div class="wrap">
    <x-glass-card class="p-4" style="text-align:center;">
        <h1 style="margin:0 0 8px;font-weight:900;color:var(--ds-heading);"><x-icon name="estrategicos" style="width:32px;height:32px;vertical-align:middle;margin-right:8px"></x-icon> Procesos Estrategicos</h1>
        <p style="color:var(--ds-muted);margin:0 0 20px;">Selecciona una opcion para ver su contenido:</p>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('estrategicos.planeamiento') }}" class="menu-link"><x-icon name="planeamiento" style="width:22px;height:22px"></x-icon> Planeamiento Estrategico</a>
            <a href="{{ route('estrategicos.calidad') }}" class="menu-link"><x-icon name="calidad" style="width:22px;height:22px"></x-icon> Gestion de Calidad</a>
            <a href="{{ route('estrategicos.innovacion') }}" class="menu-link"><x-icon name="innovacion" style="width:22px;height:22px"></x-icon> Innovacion y Mejora</a>
        </div>
    </x-glass-card>
</div>
@endsection
