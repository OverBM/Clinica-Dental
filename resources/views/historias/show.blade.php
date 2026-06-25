@extends('layouts.app')

@section('titulo', 'Historia clinica')

@section('contenido')
<style>
:root {
    --ds-heading: #191c1e;
    --ds-body: #43474f;
    --ds-muted: #737780;
    --ds-accent: #00326b;
    --ds-input: #e6e8ea;
}
.dash-bg {
    position: fixed;
    inset: 0;
    z-index: -2;
    background:
        linear-gradient(180deg, rgba(6, 11, 28, .70), rgba(6, 11, 28, .55)),
        url('/images/bg-dashboard.jpg') center/cover no-repeat;
}
.wrap {
    max-width: 1100px;
    margin: 26px auto 110px;
    padding: 0 14px;
}
.responsive-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 14px;
}
@media (max-width: 768px) {
    .responsive-grid {
        grid-template-columns: 1fr;
    }
}
.responsive-grid > .col-12 { grid-column: span 12; }
.responsive-grid > .col-6 { grid-column: span 6; }
.responsive-grid > .col-4 { grid-column: span 4; }
.responsive-grid > .col-2 { grid-column: span 2; }
@media (max-width: 768px) {
    .responsive-grid > .col-6,
    .responsive-grid > .col-4,
    .responsive-grid > .col-2 { grid-column: span 12; }
}
.info-block {
    background: rgba(0, 50, 107, 0.06);
    border: 1px solid rgba(0, 50, 107, 0.12);
    border-radius: 12px;
    padding: 14px 16px;
}
.info-label {
    font-weight: 700;
    color: var(--ds-accent);
    font-size: .85rem;
}
.info-value {
    margin-top: 3px;
    color: var(--ds-body);
    white-space: pre-line;
}
.btn-link {
    display: inline-flex;
    gap: 8px;
    align-items: center;
    padding: 11px 16px;
    border-radius: 12px;
    font-weight: 800;
    text-decoration: none;
    border: 1px solid rgba(0, 50, 107, 0.15);
    color: var(--ds-body);
    background: rgba(0, 50, 107, 0.06);
    transition: 0.2s;
}
.btn-link:hover {
    background: rgba(0, 50, 107, 0.12);
    transform: translateY(-2px);
}
.btn-link.primary {
    background: var(--ds-accent);
    border-color: transparent;
    color: #fff;
}
.btn-link.primary:hover {
    background: #00224d;
}
.btn-link.danger {
    background: rgba(239, 68, 68, 0.1);
    border-color: rgba(239, 68, 68, 0.3);
    color: #dc2626;
}
.hint { color: var(--ds-muted); font-size: .9rem; }
.note-card {
    padding: 14px;
    margin-bottom: 10px;
    border-radius: 12px;
    border: 1px solid rgba(0, 50, 107, 0.1);
    background: rgba(0, 50, 107, 0.03);
}
</style>

<div class="dash-bg"></div>

<div class="wrap">
    <x-glass-card class="p-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <div class="hint">Pacientes / Historia clinica</div>
            <h1 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:clamp(22px, 3.2vw, 32px);">Historia clinica — {{ $paciente->apellido }} {{ $paciente->nombre }}</h1>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <a href="{{ route('pacientes.index') }}" class="btn-link"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver a Pacientes</a>
            <img src="/images/logo.png" alt="Arte Dental" style="height:56px;">
        </div>
    </x-glass-card>

    <x-glass-card class="p-4">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <h2 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:1.4rem;">Datos del paciente</h2>
            @if (!$historia)
                <a href="{{ route('historias.create', $paciente) }}" class="btn-link primary"><x-icon name="mas" style="width:18px;height:18px"></x-icon> Crear historia clinica</a>
            @endif
        </div>
        <div class="responsive-grid">
            <div class="col-4"><div class="info-block"><div class="info-label">DNI</div><div class="info-value">{{ $paciente->dni ?? '—' }}</div></div></div>
            <div class="col-4"><div class="info-block"><div class="info-label">Telefono</div><div class="info-value">{{ $paciente->telefono ?? '—' }}</div></div></div>
            <div class="col-4"><div class="info-block"><div class="info-label">Email</div><div class="info-value">{{ $paciente->email ?? '—' }}</div></div></div>
            <div class="col-4"><div class="info-block"><div class="info-label">Fecha de nacimiento</div><div class="info-value">{{ optional($paciente->fecha_nacimiento)->format('d/m/Y') ?? '—' }}</div></div></div>
            <div class="col-4"><div class="info-block"><div class="info-label">Provincia</div><div class="info-value">{{ $paciente->provincia ?? '—' }}</div></div></div>
            <div class="col-4"><div class="info-block"><div class="info-label">Distrito</div><div class="info-value">{{ $paciente->distrito ?? '—' }}</div></div></div>
            <div class="col-12"><div class="info-block"><div class="info-label">Direccion</div><div class="info-value">{{ $paciente->direccion ?? '—' }}</div></div></div>
        </div>
    </x-glass-card>

    {{-- Escaneo 3D (visor ortodÃ³ncico Maestro3D + odontograma de referencia) --}}
    <x-glass-card class="p-4" style="margin-top:16px">
        <h2 style="margin:0 0 12px; font-weight:900; color:var(--ds-heading); font-size:1.4rem;">Escaneo 3D</h2>
        <x-visor-orto alt="Escaneo intraoral â€” {{ $paciente->nombre }} {{ $paciente->apellido }}"></x-visor-orto>
        <div style="margin: 1.5rem 0; border-top: 1px solid rgba(0, 50, 107, 0.08);"></div>
        <h3 style="margin:0 0 4px; font-weight:800; color:var(--ds-heading); font-size:1.1rem;">Odontograma</h3>
        <p style="margin:0 0 12px; font-size:0.85rem; color:#43474f;">Referencia visual â€” 32 dientes (sistema FDI)</p>
        <x-odontograma :pacienteId="$paciente->id"></x-odontograma>
    </x-glass-card>

    <x-glass-card class="p-4" style="margin-top:16px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <h2 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:1.4rem;">Historia clinica</h2>
            @if ($historia)
                <a href="{{ route('notas.create', ['historia' => $historia->id]) }}" class="btn-link primary"><x-icon name="mas" style="width:18px;height:18px"></x-icon> Nueva nota clinica</a>
            @endif
        </div>
        @if ($historia)
            <div class="responsive-grid">
                <div class="col-4"><div class="info-block"><div class="info-label">Odontologo</div><div class="info-value">{{ optional($historia->odontologo)->name ?? '—' }}</div></div></div>
                <div class="col-4"><div class="info-block"><div class="info-label">Fecha de apertura</div><div class="info-value">{{ optional($historia->fecha_apertura)->format('d/m/Y') ?? '—' }}</div></div></div>
                <div class="col-4"><div class="info-block"><div class="info-label">Estado</div><div class="info-value">{{ $historia->estado ?? '—' }}</div></div></div>
                <div class="col-12"><div class="info-block"><div class="info-label">Motivo de consulta</div><div class="info-value">{{ $historia->motivo_consulta ?? '—' }}</div></div></div>
                <div class="col-12"><div class="info-block"><div class="info-label">Diagnostico</div><div class="info-value">{{ $historia->diagnostico ?? '—' }}</div></div></div>
                <div class="col-12"><div class="info-block"><div class="info-label">Plan de tratamiento</div><div class="info-value">{{ $historia->plan_tratamiento ?? '—' }}</div></div></div>
                <div class="col-6"><div class="info-block"><div class="info-label">Alergias</div><div class="info-value">{{ $historia->alergias ?? '—' }}</div></div></div>
                <div class="col-6"><div class="info-block"><div class="info-label">Medicamentos actuales</div><div class="info-value">{{ $historia->medicamentos ?? '—' }}</div></div></div>
                <div class="col-6"><div class="info-block"><div class="info-label">Antecedentes personales</div><div class="info-value">{{ $historia->antecedentes_personales ?? '—' }}</div></div></div>
                <div class="col-6"><div class="info-block"><div class="info-label">Antecedentes familiares</div><div class="info-value">{{ $historia->antecedentes_familiares ?? '—' }}</div></div></div>
                <div class="col-12"><div class="info-block"><div class="info-label">Habitos</div><div class="info-value">{{ $historia->habitos ?? '—' }}</div></div></div>
                <div class="col-2"><div class="info-block"><div class="info-label">PA</div><div class="info-value">{{ $historia->pa ?? '—' }}</div></div></div>
                <div class="col-2"><div class="info-block"><div class="info-label">FC</div><div class="info-value">{{ $historia->fc ?? '—' }}</div></div></div>
                <div class="col-2"><div class="info-block"><div class="info-label">FR</div><div class="info-value">{{ $historia->fr ?? '—' }}</div></div></div>
                <div class="col-2"><div class="info-block"><div class="info-label">Temp</div><div class="info-value">{{ $historia->temp ?? '—' }}</div></div></div>
                <div class="col-2"><div class="info-block"><div class="info-label">SatO2</div><div class="info-value">{{ $historia->sato2 ?? '—' }}</div></div></div>
                <div class="col-12"><div class="info-block"><div class="info-label">Examen extraoral</div><div class="info-value">{{ $historia->examen_extraoral ?? '—' }}</div></div></div>
                <div class="col-12"><div class="info-block"><div class="info-label">Examen intraoral</div><div class="info-value">{{ $historia->examen_intraoral ?? '—' }}</div></div></div>
            </div>
        @else
            <p class="hint">Aun no se ha registrado una historia clinica para este paciente.</p>
        @endif
    </x-glass-card>

    <x-glass-card class="p-4" style="margin-top:16px">
        <h2 style="margin:0 0 12px; font-weight:900; color:var(--ds-heading); font-size:1.4rem;">Notas clinicas</h2>
        @if ($historia && $historia->notas->count())
            @foreach ($historia->notas as $n)
                <div class="note-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px">
                        <div>
                            <strong style="color:var(--ds-heading);">{{ optional($n->fecha)->format('d/m/Y H:i') }}</strong>
                            @if ($n->cita_id)
                                <span class="hint"> &middot; cita #{{ $n->cita_id }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('notas.destroy', $n) }}" onsubmit="return confirm('Â¿Eliminar esta nota?')">
                            @csrf @method('DELETE')
                            <button class="btn-link danger" type="submit"><x-icon name="eliminar" style="width:16px;height:16px"></x-icon> Eliminar</button>
                        </form>
                    </div>
                    @if ($n->procedimiento)
                        <div style="margin-top:6px"><span class="info-label">Procedimiento</span><div class="info-value">{{ $n->procedimiento }}</div></div>
                    @endif
                    @if ($n->evolucion)
                        <div style="margin-top:6px"><span class="info-label">Evolucion</span><div class="info-value">{{ $n->evolucion }}</div></div>
                    @endif
                    @if ($n->indicaciones)
                        <div style="margin-top:6px"><span class="info-label">Indicaciones</span><div class="info-value">{{ $n->indicaciones }}</div></div>
                    @endif
                </div>
            @endforeach
        @else
            <p class="hint">Aun no hay notas clinicas.</p>
        @endif
    </x-glass-card>
</div>
@endsection
