@extends('layouts.app')
@section('titulo', 'Soporte · Administraci&oacute;n')

@section('contenido')
    <div class="py-8" style="max-width:1120px;margin:0 auto;">
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:24px;">
            <a href="{{ route('dashboard') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9999px;background:#00326b;color:#fff;font-weight:600;font-size:0.85rem;text-decoration:none;">
                <x-icon name="salir" style="width:14px;height:14px;" />
                Volver
            </a>
        </div>

        <x-glass-card>
            <div style="display:flex;align-items:center;gap:12px;padding:20px 24px;background:#f2f4f6;border-radius:1rem 1rem 0 0;">
                <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:9999px;background:#e6e8ea;color:#43474f;font-size:0.8rem;font-weight:600;">
                    <x-icon name="administracion" style="width:14px;height:14px;" />
                    Soporte
                </span>
                <h1 style="margin:0;font-size:1.4rem;font-weight:800;color:#191c1e;">Administraci&oacute;n</h1>
            </div>

            <div style="display:grid;gap:20px;padding:24px;">
                <div style="display:grid;gap:20px;grid-template-columns:1fr;@media(min-width:1000px){grid-template-columns:1.1fr .9fr}">
                    <div style="padding:20px;border-radius:1rem;background:#f2f4f6;">
                        <h3 style="margin:0 0 12px;color:#191c1e;font-weight:700;font-size:1rem;">Subprocesos</h3>
                        <ul style="margin:0;padding-left:18px;color:#43474f;">
                            <li style="margin:6px 0;"><b>Gesti&oacute;n documental</b> (contratos, consentimientos, pol&iacute;ticas).</li>
                            <li style="margin:6px 0;"><b>Compras &amp; Proveedores</b> (requerimientos, &oacute;rdenes, evaluaci&oacute;n).</li>
                            <li style="margin:6px 0;"><b>Activos &amp; Mantenimiento</b> (inventario, odontolog&iacute;a, TI).</li>
                            <li style="margin:6px 0;"><b>Talento &amp; Turnos</b> (perfiles, capacitaciones, programaci&oacute;n).</li>
                            <li style="margin:6px 0;"><b>Atenci&oacute;n al cliente</b> (quejas/sugerencias, SLA de respuesta).</li>
                        </ul>
                    </div>

                    <div style="padding:20px;border-radius:1rem;background:#f2f4f6;">
                        <h3 style="margin:0 0 12px;color:#191c1e;font-weight:700;font-size:1rem;">Indicadores</h3>
                        <x-table>
                            <thead>
                                <tr>
                                    <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Indicador</th>
                                    <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Meta</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">Ciclo de compra</td><td class="px-4 py-3 text-on-surface">&le; 5 d&iacute;as</td></tr>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">Stock cr&iacute;tico</td><td class="px-4 py-3 text-on-surface">0 quiebres</td></tr>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">SLA respuestas</td><td class="px-4 py-3 text-on-surface">&le; 24 h</td></tr>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">Capacitaciones</td><td class="px-4 py-3 text-on-surface">1/mes por rol</td></tr>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">Documentos vigentes</td><td class="px-4 py-3 text-on-surface">100%</td></tr>
                            </tbody>
                        </x-table>
                    </div>
                </div>

                <div style="padding:20px;border-radius:1rem;background:#f2f4f6;">
                    <h3 style="margin:0 0 12px;color:#191c1e;font-weight:700;font-size:1rem;">Puntos clave</h3>
                    <ul style="margin:0;padding-left:18px;color:#43474f;">
                        <li style="margin:6px 0;">Flujo de <b>compras&rarr;ingreso a almac&eacute;n&rarr;consumo</b> con trazabilidad.</li>
                        <li style="margin:6px 0;">Control de <b>vencimientos</b> (insumos cl&iacute;nicos) y <b>mantenimientos</b> preventivos.</li>
                        <li style="margin:6px 0;">Gesti&oacute;n de <b>turnos</b> y <b>cobertura</b> por especialidad.</li>
                        <li style="margin:6px 0;">Registro y atenci&oacute;n de <b>quejas/sugerencias</b> con m&eacute;tricas.</li>
                    </ul>
                    <div style="display:flex;gap:8px;margin-top:12px;">
                        <span style="display:inline-block;padding:3px 10px;border-radius:9999px;background:#e6e8ea;color:#43474f;font-size:0.75rem;font-weight:600;">Responsable: Administraci&oacute;n</span>
                    </div>
                </div>
            </div>
        </x-glass-card>
    </div>
@endsection
