@extends('layouts.app')

@section('titulo', 'Gestion de calidad')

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
    z-index: -3;
    background: linear-gradient(180deg, rgba(6, 11, 28, .86), rgba(6, 11, 28, .58)), url('/images/bg-dashboard.jpg') center/cover no-repeat;
}
.wrap {
    min-height: 100dvh;
    display: grid;
    place-items: start center;
    padding: clamp(90px, 10vw, 130px) 18px 96px;
}
.panel {
    width: min(1080px, 96vw);
    border-radius: 22px;
    overflow: clip;
}
.btn-volver {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 30;
    padding: 10px 16px;
    border-radius: 12px;
    color: #fff;
    text-decoration: none;
    font-weight: 800;
    background: linear-gradient(180deg, rgba(255,255,255,.14), rgba(255,255,255,.08));
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.12);
    transition: .2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-volver:hover {
    background: var(--ds-accent);
    transform: translateY(-2px);
}
.logo-fijo {
    position: fixed;
    top: 86px;
    left: 22px;
    z-index: 20;
}
.logo-fijo img { height: 56px; }
.content-grid {
    display: grid;
    gap: 16px;
}
@media(min-width:980px) {
    .content-grid { grid-template-columns: 1fr 1fr; }
}
.card-estr {
    border: 1px solid rgba(0, 50, 107, 0.12);
    border-radius: 16px;
    background: rgba(0, 50, 107, 0.04);
    padding: 16px 18px;
}
.card-estr h3 {
    margin: 0 0 8px;
    color: var(--ds-heading);
    font-weight: 900;
}
.card-estr p, .card-estr li { color: var(--ds-body); }
.card-estr ul { margin: 0; padding-left: 18px; }
.card-estr li { margin: 6px 0; }
.pill {
    display: inline-block;
    margin-top: 8px;
    padding: .22rem .6rem;
    border: 1px solid rgba(0, 50, 107, 0.15);
    border-radius: 999px;
    color: var(--ds-body);
    font-size: .85rem;
    background: var(--ds-input);
}
</style>

<div class="bg"></div>
<a href="{{ route('dashboard') }}" class="btn-volver"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver al panel</a>
<div class="logo-fijo"><img src="/images/logo.png" alt="ArteDental"></div>

<div class="wrap">
    <main class="panel" role="main" aria-labelledby="ttl">
        <x-glass-card class="p-0" style="overflow:clip;">
            <div style="display:flex;gap:12px;align-items:center;justify-content:space-between;padding:20px 22px;background:var(--ds-accent);color:#fff;">
                <h1 id="ttl" style="margin:0;font-weight:900;font-size:clamp(22px,3.2vw,30px);"><x-icon name="calidad" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Gestion de calidad</h1>
                <span style="color:rgba(255,255,255,.7);font-size:.9rem;">Nos comprometemos con tu seguridad y satisfaccion</span>
            </div>
            <div style="padding:22px;color:var(--ds-body);display:grid;gap:16px;">
                <div class="content-grid">
                    <div class="card-estr">
                        <h3>Politica de calidad para pacientes</h3>
                        <ul>
                            <li>Trato digno y confidencialidad de tu informacion clinica.</li>
                            <li>Consentimiento informado claro antes de cada procedimiento.</li>
                            <li>Esterilizacion y bioseguridad conforme a normativa vigente.</li>
                            <li>Comunicacion empatica y seguimiento post-atencion.</li>
                        </ul>
                        <span class="pill">Seguridad del paciente</span>
                        <span class="pill">Etica profesional</span>
                    </div>
                    <div class="card-estr">
                        <h3>Compromisos de servicio</h3>
                        <ul>
                            <li>Respeto del horario de tu cita y tiempos de espera razonables.</li>
                            <li>Explicacion de alternativas terapeuticas y presupuesto transparente.</li>
                            <li>Atencion de urgencias odontologicas en horario extendido.</li>
                            <li>Canal de sugerencias y reclamos con respuesta oportuna.</li>
                        </ul>
                        <span class="pill">Transparencia</span>
                        <span class="pill">Mejora continua</span>
                    </div>
                </div>
                <div class="card-estr">
                    <h3>Derechos y deberes</h3>
                    <ul>
                        <li><b>Derechos:</b> Informacion clara, privacidad, consentimiento, segunda opinion y acceso a tu historia clinica.</li>
                        <li><b>Deberes:</b> Cuidar tu salud bucal, brindar datos veraces, respetar horarios y normas de bioseguridad.</li>
                    </ul>
                </div>
            </div>
        </x-glass-card>
    </main>
</div>
@endsection
