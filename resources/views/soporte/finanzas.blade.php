@extends('layouts.app')
@section('titulo', 'Soporte · Finanzas')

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
                    <x-icon name="finanzas" style="width:14px;height:14px;" />
                    Soporte
                </span>
                <h1 style="margin:0;font-size:1.4rem;font-weight:800;color:#191c1e;">Finanzas</h1>
            </div>

            <div style="display:grid;gap:20px;padding:24px;">
                <div style="display:grid;gap:20px;grid-template-columns:1fr;@media(min-width:1000px){grid-template-columns:1.1fr .9fr}">
                    <div style="padding:20px;border-radius:1rem;background:#f2f4f6;">
                        <h3 style="margin:0 0 12px;color:#191c1e;font-weight:700;font-size:1rem;">Subprocesos</h3>
                        <ul style="margin:0;padding-left:18px;color:#43474f;">
                            <li style="margin:6px 0;"><b>Presupuesto &amp; Contabilidad</b> (ingresos/egresos, plan anual).</li>
                            <li style="margin:6px 0;"><b>Cuentas por cobrar</b> (facturas/boletas, convenios, seguimiento).</li>
                            <li style="margin:6px 0;"><b>Caja y Bancos</b> (arqueos, conciliaciones, dep&oacute;sitos).</li>
                            <li style="margin:6px 0;"><b>Cuentas por pagar</b> (proveedores, compras, servicios).</li>
                            <li style="margin:6px 0;"><b>Reportes</b> (estado de resultados, flujo de caja, indicadores).</li>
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
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">DSO (d&iacute;as de cobro)</td><td class="px-4 py-3 text-on-surface">&le; 15 d&iacute;as</td></tr>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">Conciliaci&oacute;n bancaria</td><td class="px-4 py-3 text-on-surface">100% mensual</td></tr>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">Exactitud de arqueo</td><td class="px-4 py-3 text-on-surface">100%</td></tr>
                                <tr class="border-b border-outline-variant/10"><td class="px-4 py-3 text-on-surface">Margen operativo</td><td class="px-4 py-3 text-on-surface">&ge; objetivo anual</td></tr>
                            </tbody>
                        </x-table>
                    </div>
                </div>

                <div style="padding:20px;border-radius:1rem;background:#f2f4f6;">
                    <h3 style="margin:0 0 12px;color:#191c1e;font-weight:700;font-size:1rem;">Registrar Pago (Cuentas por Cobrar / Caja y Bancos)</h3>
                    <ul style="margin:0;padding-left:18px;color:#43474f;">
                        <li style="margin:6px 0;"><b>Cu&aacute;ndo:</b> al cancelar una atenci&oacute;n/plan de tratamiento o una cuota de convenio.</li>
                        <li style="margin:6px 0;"><b>Datos m&iacute;nimos:</b> paciente, documento (boleta/factura), concepto, monto, medio (efectivo/TPV/transferencia), fecha, cajero, observaci&oacute;n.</li>
                        <li style="margin:6px 0;"><b>Validaciones:</b> total &le; saldo pendiente; forma de pago obligatoria; prohibir duplicados por N&deg; de operaci&oacute;n.</li>
                        <li style="margin:6px 0;"><b>Autom&aacute;tico:</b> actualizar saldo del paciente; generar asiento contable; emitir comprobante PDF.</li>
                        <li style="margin:6px 0;"><b>Reportes:</b> arqueo diario, ventas por m&eacute;todo de pago, cartera por vencer.</li>
                    </ul>
                    <div style="display:flex;gap:8px;margin-top:12px;">
                        <span style="display:inline-block;padding:3px 10px;border-radius:9999px;background:#e6e8ea;color:#43474f;font-size:0.75rem;font-weight:600;">Responsable: Caja</span>
                        <span style="display:inline-block;padding:3px 10px;border-radius:9999px;background:#e6e8ea;color:#43474f;font-size:0.75rem;font-weight:600;">Soporte: Contabilidad</span>
                    </div>
                    <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap;">
                        <a href="{{ route('soporte.finanzas.pagos.create') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9999px;background:#00326b;color:#fff;font-weight:600;font-size:0.85rem;text-decoration:none;">
                            <x-icon name="pago" style="width:16px;height:16px;" />
                            Registrar Pago
                        </a>
                        <a href="{{ route('soporte.finanzas.pagos.index') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9999px;background:#fff;color:#00326b;font-weight:600;font-size:0.85rem;text-decoration:none;border:1.5px solid #00326b;">
                            <x-icon name="payments" style="width:16px;height:16px;" />
                            Pagos Registrados
                        </a>
                    </div>
                </div>
            </div>
        </x-glass-card>
    </div>
@endsection
