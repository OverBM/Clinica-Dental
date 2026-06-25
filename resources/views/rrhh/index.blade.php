@extends('layouts.app')
@section('titulo', 'Gestión de RRHH')

@section('contenido')
    <div class="py-8" style="max-width:900px;margin:0 auto;">
        <x-glass-card class="p-6">
            <div class="text-center mb-2">
                <img src="/images/logo.png" alt="Arte Dental" style="height:56px;margin:0 auto 16px;">
                <h1 style="font-size:clamp(26px,4vw,34px);font-weight:800;color:#191c1e;margin-bottom:6px;">Gesti&oacute;n de Recursos Humanos</h1>
                <p style="color:#737780;font-size:0.95rem;margin-bottom:0;">Selecciona una de las opciones para administrar el personal de la cl&iacute;nica.</p>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;margin-top:28px;">
                <a href="{{ route('users.index') }}" class="btn-card-rrhh" style="display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:12px;padding:32px 20px;border-radius:1rem;background:#f2f4f6;color:#191c1e;font-weight:700;font-size:1.05rem;text-decoration:none;transition:all .2s ease;">
                    <x-icon name="usuario" style="width:36px;height:36px;color:#00326b;" />
                    <span>Gesti&oacute;n de usuarios</span>
                </a>

                <a href="{{ route('odontologos.config') }}" class="btn-card-rrhh" style="display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:12px;padding:32px 20px;border-radius:1rem;background:#f2f4f6;color:#191c1e;font-weight:700;font-size:1.05rem;text-decoration:none;transition:all .2s ease;">
                    <x-icon name="tooth" style="width:36px;height:36px;color:#00326b;" />
                    <span>Configurar odont&oacute;logos</span>
                </a>
            </div>

            <div class="text-center" style="margin-top:36px;">
                <a href="{{ route('dashboard') }}" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:9999px;background:#00326b;color:#fff;font-weight:600;font-size:0.9rem;text-decoration:none;transition:opacity .2s;">
                    <x-icon name="salir" style="width:16px;height:16px;" />
                    Volver al panel principal
                </a>
            </div>
        </x-glass-card>
    </div>

    <style>
        .btn-card-rrhh:hover {
            background: #e6e8ea;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,50,107,0.12);
        }
    </style>
@endsection
