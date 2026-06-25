@extends('layouts.app')

@section('titulo', 'Seguimiento del Paciente')

@section('contenido')
<style>
:root {
    --ds-heading: #191c1e;
    --ds-body: #43474f;
    --ds-muted: #737780;
    --ds-accent: #00326b;
    --ds-input: #e6e8ea;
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
    max-width: 1200px;
    margin: 30px auto 100px;
    padding: 0 14px;
}
.input-ghost {
    padding: 10px 14px;
    border-radius: 12px;
    border: 1px solid var(--ds-input);
    background: var(--ds-input);
    color: var(--ds-heading);
    outline: none;
    transition: all .2s ease;
}
.input-ghost:focus {
    border-color: var(--ds-accent);
    box-shadow: 0 0 6px rgba(0, 50, 107, 0.3);
}
select.input-ghost option { background: #fff; color: var(--ds-heading); }
.btn-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 12px;
    font-weight: 700;
    text-decoration: none;
    color: var(--ds-body);
    background: rgba(0, 50, 107, 0.06);
    border: 1px solid rgba(0, 50, 107, 0.15);
    transition: .2s;
}
.btn-link:hover { background: rgba(0, 50, 107, 0.12); transform: translateY(-2px); }
.btn-link.primary { background: var(--ds-accent); color: #fff; border-color: transparent; }
.btn-link.primary:hover { background: #00224d; }
.tabla-seguimiento {
    width: 100%;
    border-collapse: collapse;
}
.tabla-seguimiento th,
.tabla-seguimiento td {
    padding: 12px 14px;
    text-align: left;
}
.tabla-seguimiento th {
    background: var(--ds-accent);
    color: #fff;
    text-transform: uppercase;
    letter-spacing: .6px;
    font-size: 13px;
}
.tabla-seguimiento tr:hover td {
    background: rgba(0, 50, 107, 0.04);
}
.status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 9999px;
    font-size: .8rem;
    font-weight: 700;
    border: 1px solid rgba(0, 50, 107, 0.15);
}
.status-badge.ok { background: rgba(0, 150, 0, 0.1); color: #166534; }
.status-badge.warn { background: rgba(200, 150, 0, 0.1); color: #854d0e; }
.empty-state {
    padding: 14px;
    border-radius: 12px;
    background: rgba(0, 50, 107, 0.04);
    border: 1px dashed rgba(0, 50, 107, 0.15);
    color: var(--ds-muted);
    text-align: center;
}
</style>

<div class="bg"></div>

<div class="wrap">
    <x-glass-card class="p-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <div style="color:var(--ds-muted);font-size:.9rem;">Operativos / Seguimiento</div>
            <h1 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:clamp(24px, 3.5vw, 36px);"><x-icon name="seguimiento" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Seguimiento del Paciente</h1>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <a href="{{ route('dashboard') }}" class="btn-link"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver al Panel</a>
            <img src="/images/logo.png" alt="Arte Dental" style="height:58px;">
        </div>
    </x-glass-card>

    <x-glass-card class="p-4">
        <form method="GET" action="{{ route('operativos.seguimiento') }}" style="display:flex;flex-wrap:wrap;gap:10px;width:100%;">
            <input type="date" name="fecha" class="input-ghost" value="{{ request('fecha') }}">
            <select name="estado" class="input-ghost">
                <option value="">Estado (todos)</option>
                <option value="atendida" @selected(request('estado') === 'atendida')>Atendida</option>
                <option value="seguimiento" @selected(request('estado') === 'seguimiento')>En seguimiento</option>
                <option value="programada" @selected(request('estado') === 'programada')>Programada</option>
                <option value="cancelada" @selected(request('estado') === 'cancelada')>Cancelada</option>
            </select>
            <button class="btn-link primary" type="submit"><x-icon name="buscar" style="width:16px;height:16px"></x-icon> Filtrar</button>
            <a href="{{ route('operativos.seguimiento') }}" class="btn-link">Limpiar</a>
        </form>
    </x-glass-card>

    <x-glass-card class="p-4" style="margin-top:12px">
        @if (($citas ?? collect())->count() === 0)
            <div class="empty-state">No hay pacientes en seguimiento actualmente.</div>
        @else
            <div style="overflow-x:auto;">
                <table class="tabla-seguimiento">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Paciente</th>
                            <th>Odontologo</th>
                            <th>Motivo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($citas as $c)
                            <tr>
                                <td style="color:var(--ds-body)">{{ \Carbon\Carbon::parse($c->fecha)->format('d/m/Y') }} {{ $c->hora_inicio }}</td>
                                <td style="color:var(--ds-body)">{{ $c->paciente->apellido }}, {{ $c->paciente->nombre }}</td>
                                <td style="color:var(--ds-body)">{{ $c->odontologo->name ?? '&mdash;' }}</td>
                                <td style="color:var(--ds-body)">{{ $c->motivo ?? '&mdash;' }}</td>
                                <td>
                                    @php
                                        $map = [
                                            'atendida' => ['txt' => 'Atendida', 'cls' => 'ok'],
                                            'seguimiento' => ['txt' => 'Seguimiento', 'cls' => 'warn'],
                                        ];
                                        $m = $map[$c->estado] ?? ['txt' => ucfirst($c->estado), 'cls' => ''];
                                    @endphp
                                    <span class="status-badge {{ $m['cls'] }}">{{ $m['txt'] }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('historias.show', $c->paciente) }}" class="btn-link"><x-icon name="historia" style="width:16px;height:16px"></x-icon> Ver historia</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-glass-card>
</div>
@endsection
