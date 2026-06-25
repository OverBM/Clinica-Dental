@extends('layouts.app')

@section('titulo', 'Tratamiento Odontologico')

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
    max-width: 1100px;
    margin: 26px auto 80px;
    padding: 0 14px;
}
.input-ghost {
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid var(--ds-input);
    background: var(--ds-input);
    color: var(--ds-heading);
    outline: none;
    transition: .2s;
}
.input-ghost:focus {
    border-color: var(--ds-accent);
    box-shadow: 0 0 0 3px rgba(0, 50, 107, 0.2);
}
select.input-ghost option { background: #fff; color: var(--ds-heading); }
label { font-weight: 700; font-size: .9rem; color: var(--ds-heading); }
.hint { color: var(--ds-muted); }
.btn-link {
    display: inline-flex;
    gap: 6px;
    align-items: center;
    padding: 10px 14px;
    border-radius: 10px;
    font-weight: 800;
    text-decoration: none;
    color: var(--ds-body);
    background: rgba(0, 50, 107, 0.06);
    border: 1px solid rgba(0, 50, 107, 0.15);
    transition: .25s;
}
.btn-link:hover { background: rgba(0, 50, 107, 0.12); transform: translateY(-2px); }
.btn-link.primary { background: var(--ds-accent); border-color: transparent; color: #fff; }
.btn-link.primary:hover { background: #00224d; }
.responsive-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 12px;
}
@media (max-width: 768px) { .responsive-grid { grid-template-columns: 1fr; } }
.responsive-grid > .col-3 { grid-column: span 3; }
.responsive-grid > .col-4 { grid-column: span 4; }
.responsive-grid > .col-2 { grid-column: span 2; }
.responsive-grid > .col-12 { grid-column: span 12; }
@media (max-width: 980px) {
    .responsive-grid > .col-3,
    .responsive-grid > .col-4,
    .responsive-grid > .col-2 { grid-column: span 12; }
}
.tabla-cristal {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
}
.tabla-cristal thead th {
    font-size: .78rem;
    text-transform: uppercase;
    letter-spacing: .8px;
    text-align: left;
    padding: 10px 12px;
    color: #fff;
    background: var(--ds-accent);
    border-radius: 10px 10px 0 0;
}
.tabla-cristal tbody tr {
    background: rgba(0, 50, 107, 0.04);
    border-radius: 10px;
}
.tabla-cristal tbody td {
    padding: 12px 14px;
    vertical-align: top;
    color: var(--ds-body);
}
.badge-nota {
    background: var(--ds-input);
    border: 1px solid rgba(0, 50, 107, 0.15);
    padding: .25rem .55rem;
    border-radius: 999px;
    font-size: .75rem;
    color: var(--ds-heading);
}
</style>

<div class="bg"></div>

<div class="wrap">
    <x-glass-card class="p-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:clamp(22px, 3.2vw, 32px);"><x-icon name="tratamiento" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Tratamiento Odontologico</h1>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-link"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver al Panel</a>
    </x-glass-card>

    <div style="display:grid; grid-template-columns:1fr 200px; gap:12px;">
    <x-glass-card class="p-4">
        <form class="responsive-grid" method="GET">
            <div class="col-4">
                <label>Buscar paciente (nombre / apellido / DNI)</label>
                <input type="text" name="buscar" class="input-ghost" value="{{ $filters['buscar'] ?? '' }}" placeholder="Ej. Juan, Perez, 7123...">
            </div>
            <div class="col-3">
                <label>Odontologo</label>
                <select name="odontologo_id" class="input-ghost">
                    <option value="">(todos)</option>
                    @foreach ($odontologos as $o)
                        <option value="{{ $o->id }}" @selected(($filters['odontologo_id'] ?? '') == $o->id)>{{ $o->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-3">
                <label>Estado</label>
                <select name="estado" class="input-ghost">
                    <option value="">(activos)</option>
                    <option value="abierta" @selected(($filters['estado'] ?? '') === 'abierta')>Abierta</option>
                    <option value="en_tratamiento" @selected(($filters['estado'] ?? '') === 'en_tratamiento')>En tratamiento</option>
                    <option value="cerrada" @selected(($filters['estado'] ?? '') === 'cerrada')>Cerrada</option>
                </select>
            </div>
            <div class="col-3"></div>
            <div class="col-3">
                <label>Desde</label>
                <input type="date" name="desde" class="input-ghost" value="{{ $filters['desde'] ?? '' }}">
            </div>
            <div class="col-3">
                <label>Hasta</label>
                <input type="date" name="hasta" class="input-ghost" value="{{ $filters['hasta'] ?? '' }}">
            </div>
            <div class="col-2" style="display:flex;flex-direction:column;gap:6px;align-items:stretch">
                <button class="btn-link primary" type="submit" style="justify-content:center;"><x-icon name="buscar" style="width:16px;height:16px"></x-icon> Filtrar</button>
                <a href="{{ route('operativos.tratamiento') }}" class="btn-link" style="justify-content:center;">Limpiar</a>
            </div>
        </form>
    </x-glass-card>
    <x-glass-card class="p-4" style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:1rem; min-height:280px;">
        <h3 style="font-family:Manrope,sans-serif; font-weight:600; font-size:0.8rem; color:#191c1e; margin:0 0 0.5rem;">Modelo dental</h3>
        <div style="width:100%; height:240px;">
            <x-tooth-3d color="#00326b" :rotacion="true"></x-tooth-3d>
        </div>
    </x-glass-card>
    </div>

    <x-glass-card class="p-4" style="margin-top:12px">
        @if ($historias->count() === 0)
            <div class="hint">No hay tratamientos con los filtros aplicados.</div>
        @else
            <div style="overflow-x:auto;">
                <table class="tabla-cristal">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Odontologo</th>
                            <th>Apertura</th>
                            <th>Diagnostico</th>
                            <th>Plan</th>
                            <th>Ultima nota</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($historias as $h)
                            @php $nota = $h->notas->first(); @endphp
                            <tr>
                                <td>
                                    <div style="font-weight:800;color:var(--ds-heading)">{{ $h->paciente?->apellido }} {{ $h->paciente?->nombre }}</div>
                                    <div class="hint">DNI: {{ $h->paciente?->dni ?? '&mdash;' }}</div>
                                </td>
                                <td>{{ $h->odontologo?->name ?? '&mdash;' }}</td>
                                <td>{{ optional($h->fecha_apertura)->format('d/m/Y') ?? '&mdash;' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($h->diagnostico ?? '&mdash;', 60) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($h->plan_tratamiento ?? '&mdash;', 60) }}</td>
                                <td>
                                    @if ($nota)
                                        <div><span class="badge-nota">{{ optional($nota->fecha)->format('d/m/Y H:i') }}</span></div>
                                        @if ($nota->procedimiento)
                                            <div class="hint">{{ \Illuminate\Support\Str::limit($nota->procedimiento, 40) }}</div>
                                        @endif
                                    @else
                                        <span class="hint">&mdash;</span>
                                    @endif
                                </td>
                                <td style="display:flex;gap:8px;flex-wrap:wrap">
                                    <a class="btn-link" href="{{ route('historias.show', $h->paciente) }}"><x-icon name="historia" style="width:16px;height:16px"></x-icon> Ver historia</a>
                                    <a class="btn-link primary" href="{{ route('notas.create', ['historia' => $h->id]) }}"><x-icon name="mas" style="width:16px;height:16px"></x-icon> Nota</a>
                                    <a class="btn-link" href="{{ route('citas.create') }}"><x-icon name="calendario" style="width:16px;height:16px"></x-icon> Programar sesion</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:10px">
                {{ $historias->withQueryString()->links() }}
            </div>
        @endif
    </x-glass-card>
</div>
@endsection
