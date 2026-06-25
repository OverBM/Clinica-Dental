@extends('layouts.app')

@section('titulo', 'Planeamiento estrategico')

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
    .content-grid { grid-template-columns: 1.1fr .9fr; }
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
                <h1 id="ttl" style="margin:0;font-weight:900;font-size:clamp(22px,3.2vw,30px);"><x-icon name="planeamiento" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Planeamiento estrategico</h1>
                <span style="color:rgba(255,255,255,.7);font-size:.9rem;">Clinica Arte Dental &middot; Compromiso con tu salud bucal</span>
            </div>
            <div style="padding:22px;color:var(--ds-body);display:grid;gap:16px;">
                <div class="content-grid">
                    <div class="card-estr">
                        <h3>Proposito</h3>
                        <p>Brindamos atencion odontologica humana, segura y oportuna, integrando especialistas y tecnologia para sonrisas saludables.</p>
                        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:8px;">
                            <span class="pill">Centrados en el paciente</span>
                            <span class="pill">Etica y transparencia</span>
                            <span class="pill">Accesibilidad</span>
                        </div>
                    </div>
                    <div class="card-estr">
                        <h3>Identidad</h3>
                        <ul>
                            <li><b>Mision:</b> Ser la clinica de referencia en Huancayo por calidad, calidez y tecnologia.</li>
                            <li><b>Vision:</b> Transformar la salud bucal con experiencias extraordinarias y resultados confiables.</li>
                            <li><b>Valores:</b> Respeto &middot; Confidencialidad &middot; Seguridad del paciente &middot; Empatia &middot; Mejora continua.</li>
                        </ul>
                    </div>
                </div>
                <div class="card-estr">
                    <h3>Objetivos para nuestros pacientes</h3>
                    <ul>
                        <li>Atencion a tiempo y comunicacion clara en cada etapa del tratamiento.</li>
                        <li>Planes de tratamiento personalizados y presupuestos transparentes.</li>
                        <li>Ambientes seguros, esterilizacion rigurosa y consentimiento informado.</li>
                        <li>Seguimiento post-atencion y educacion preventiva.</li>
                    </ul>
                </div>
                <div class="card-estr">
                    <h3>Servicios destacados</h3>
                    <ul>
                        <li>Odontologia general y de urgencias.</li>
                        <li>Ortodoncia, endodoncia, periodoncia, rehabilitacion y estetica.</li>
                        <li>Radiografias intraorales y diagnosticos digitales.</li>
                        <li>Facilidades de pago y recordatorios de citas.</li>
                    </ul>
                </div>
            </div>
        </x-glass-card>
    </main>
</div>
@endsection
