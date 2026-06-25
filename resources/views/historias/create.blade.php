@extends('layouts.app')

@section('titulo', 'Nueva historia clinica')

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
.input-ghost {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid var(--ds-input);
    background: var(--ds-input);
    color: var(--ds-heading);
    outline: none;
    transition: .2s;
    -webkit-text-fill-color: var(--ds-heading);
}
.input-ghost:focus {
    border-color: var(--ds-accent);
    box-shadow: 0 0 0 3px rgba(0, 50, 107, 0.2);
}
select.input-ghost option {
    background: #fff;
    color: var(--ds-heading);
}
textarea.input-ghost {
    min-height: 110px;
    resize: vertical;
}
label {
    display: block;
    margin: 4px 0 6px;
    color: var(--ds-heading);
    font-weight: 700;
    font-size: .92rem;
}
.section-title {
    margin: 0 0 10px;
    color: var(--ds-heading);
    font-weight: 800;
}
.hint {
    color: var(--ds-muted);
    font-size: .78rem;
    margin-top: 6px;
}
.error {
    color: #dc2626;
    font-size: .86rem;
    margin-top: 6px;
}
.responsive-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 14px;
}
@media (max-width: 768px) {
    .responsive-grid { grid-template-columns: 1fr; }
}
.responsive-grid > .col-12 { grid-column: span 12; }
.responsive-grid > .col-6 { grid-column: span 6; }
.responsive-grid > .col-4 { grid-column: span 4; }
@media (max-width: 768px) {
    .responsive-grid > .col-6,
    .responsive-grid > .col-4 { grid-column: span 12; }
}
.form-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 16px;
}
</style>

<div class="dash-bg"></div>

<div class="wrap">
    <x-glass-card class="p-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <div class="hint">Pacientes / Historia clinica</div>
            <h1 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:clamp(22px, 3.2vw, 32px);">Crear historia clinica &mdash; {{ $paciente->apellido }} {{ $paciente->nombre }}</h1>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <a href="{{ route('historias.show', $paciente) }}" style="display:inline-flex;align-items:center;gap:6px;padding:10px 14px;border-radius:12px;font-weight:800;text-decoration:none;color:var(--ds-body);background:rgba(0,50,107,0.06);border:1px solid rgba(0,50,107,0.15);"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver</a>
            <img src="/images/logo.png" alt="ArteDental" style="height:56px;">
        </div>
    </x-glass-card>

    <form method="POST" action="{{ route('historias.store', $paciente) }}" autocomplete="off">
        @csrf
        <x-glass-card class="p-4">
            <h3 class="section-title">Asignacion</h3>
            <div class="responsive-grid">
                <div class="col-6">
                    <label for="odontologo_id">Odontologo</label>
                    <select id="odontologo_id" name="odontologo_id" class="input-ghost" required>
                        <option value="">&mdash; Seleccionar &mdash;</option>
                        @foreach ($odontologos as $doc)
                            <option value="{{ $doc->id }}" @selected(old('odontologo_id') == $doc->id)>
                                {{ $doc->name }} ({{ $doc->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('odontologo_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="fecha_apertura">Fecha de apertura</label>
                    <input type="date" id="fecha_apertura" name="fecha_apertura" class="input-ghost" value="{{ old('fecha_apertura', now()->toDateString()) }}">
                    @error('fecha_apertura')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h3 class="section-title" style="margin-top:18px;">Evaluacion</h3>
            <div class="responsive-grid">
                <div class="col-12">
                    <label for="motivo_consulta">Motivo de consulta</label>
                    <textarea id="motivo_consulta" name="motivo_consulta" class="input-ghost" placeholder="Describe el motivo principal...">{{ old('motivo_consulta') }}</textarea>
                    @error('motivo_consulta')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="diagnostico">Diagnostico</label>
                    <textarea id="diagnostico" name="diagnostico" class="input-ghost" placeholder="Diagnostico clinico y hallazgos...">{{ old('diagnostico') }}</textarea>
                    @error('diagnostico')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="plan_tratamiento">Plan de tratamiento</label>
                    <textarea id="plan_tratamiento" name="plan_tratamiento" class="input-ghost" placeholder="Procedimientos propuestos, sesiones y consideraciones...">{{ old('plan_tratamiento') }}</textarea>
                    @error('plan_tratamiento')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h3 class="section-title" style="margin-top:18px;">Antecedentes (opcional)</h3>
            <div class="responsive-grid">
                <div class="col-6">
                    <label for="alergias">Alergias</label>
                    <textarea id="alergias" name="alergias" class="input-ghost" placeholder="Medicamentos, anestesicos, alimentos...">{{ old('alergias') }}</textarea>
                </div>
                <div class="col-6">
                    <label for="medicamentos">Medicamentos actuales</label>
                    <textarea id="medicamentos" name="medicamentos" class="input-ghost" placeholder="Nombre y dosis si aplica...">{{ old('medicamentos') }}</textarea>
                </div>
                <div class="col-6">
                    <label for="antecedentes_personales">Antecedentes personales</label>
                    <textarea id="antecedentes_personales" name="antecedentes_personales" class="input-ghost">{{ old('antecedentes_personales') }}</textarea>
                </div>
                <div class="col-6">
                    <label for="antecedentes_familiares">Antecedentes familiares</label>
                    <textarea id="antecedentes_familiares" name="antecedentes_familiares" class="input-ghost">{{ old('antecedentes_familiares') }}</textarea>
                </div>
                <div class="col-12">
                    <label for="habitos">Habitos</label>
                    <textarea id="habitos" name="habitos" class="input-ghost" placeholder="Bruxismo, tabaquismo, etc.">{{ old('habitos') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <x-secondary-button onclick="window.location.href='{{ route('historias.show', $paciente) }}'">Cancelar</x-secondary-button>
                <x-primary-button><x-icon name="verificar" style="width:18px;height:18px"></x-icon> Guardar historia</x-primary-button>
            </div>
        </x-glass-card>
    </form>
</div>
@endsection
