@extends('layouts.app')

@section('titulo', 'Innovacion y mejora')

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
.timeline {
    display: grid;
    gap: 10px;
}
.timeline-item {
    display: grid;
    grid-template-columns: 26px 1fr;
    gap: 10px;
    align-items: start;
}
.timeline-dot {
    width: 12px;
    height: 12px;
    border-radius: 9999px;
    background: var(--ds-accent);
    box-shadow: 0 0 0 5px rgba(0, 50, 107, 0.12);
    margin-top: 4px;
}
</style>

<div class="bg"></div>
<a href="{{ route('dashboard') }}" class="btn-volver"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver al panel</a>
<div class="logo-fijo"><img src="/images/logo.png" alt="ArteDental"></div>

<div class="wrap">
    <main class="panel" role="main" aria-labelledby="ttl">
        <x-glass-card class="p-0" style="overflow:clip;">
            <div style="display:flex;gap:12px;align-items:center;justify-content:space-between;padding:20px 22px;background:var(--ds-accent);color:#fff;">
                <h1 id="ttl" style="margin:0;font-weight:900;font-size:clamp(22px,3.2vw,30px);"><x-icon name="innovacion" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Innovacion y mejora continua</h1>
                <span style="color:rgba(255,255,255,.7);font-size:.9rem;">Tecnologia al servicio de tu sonrisa</span>
            </div>
            <div style="padding:22px;color:var(--ds-body);display:grid;gap:16px;">
                <div class="card-estr">
                    <h3>¿Que significa para ti?</h3>
                    <ul>
                        <li>Recordatorios de cita y reprogramacion simple.</li>
                        <li>Historia clinica digital y entrega de documentos en linea.</li>
                        <li>Imagenes y diagnosticos apoyados en herramientas digitales.</li>
                        <li>Teleorientacion para resolver dudas antes y despues del procedimiento.</li>
                    </ul>
                    <span class="pill">Experiencia paciente</span>
                    <span class="pill">Confianza y claridad</span>
                </div>
                <div class="card-estr">
                    <h3>Roadmap publico</h3>
                    <div class="timeline">
                        <div class="timeline-item"><span class="timeline-dot"></span><div><b>Q1:</b> Recordatorios por WhatsApp/SMS y confirmacion 1 clic.</div></div>
                        <div class="timeline-item"><span class="timeline-dot"></span><div><b>Q2:</b> Portal del paciente (descarga de recetas, presupuestos y constancias).</div></div>
                        <div class="timeline-item"><span class="timeline-dot"></span><div><b>Q3:</b> Firma digital de consentimientos y teleorientacion segura.</div></div>
                        <div class="timeline-item"><span class="timeline-dot"></span><div><b>Q4:</b> Apoyo inteligente al diagnostico (uso interno, validado clinicamente).</div></div>
                    </div>
                </div>
                <div class="card-estr">
                    <h3>Proteccion de tus datos</h3>
                    <ul>
                        <li>Uso responsable de informacion y acceso controlado por perfiles.</li>
                        <li>Cifrado en transito y respaldo periodico.</li>
                        <li>Respeto a tu consentimiento para comunicaciones y uso de imagenes.</li>
                    </ul>
                </div>
            </div>
        </x-glass-card>
    </main>
</div>
@endsection
