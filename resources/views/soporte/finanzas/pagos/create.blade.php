@extends('layouts.app')
@section('titulo', 'Registrar Pago')

@section('contenido')
    <div class="py-8" style="max-width:820px;margin:0 auto;">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
            <a href="{{ route('dashboard') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9999px;background:#00326b;color:#fff;font-weight:600;font-size:0.85rem;text-decoration:none;">
                <x-icon name="salir" style="width:14px;height:14px;" />
                Volver al panel
            </a>
            <img src="/images/logo.png" alt="ArteDental" style="height:40px;">
        </div>

        <x-glass-card>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 24px;background:#f2f4f6;border-radius:1rem 1rem 0 0;">
                <h1 style="margin:0;font-size:1.2rem;font-weight:800;color:#191c1e;display:flex;align-items:center;gap:10px;">
                    <x-icon name="pago" style="width:24px;height:24px;color:#00326b;" />
                    Registrar Pago
                </h1>
                <span style="color:#737780;font-size:0.85rem;">Moneda: <b style="color:#191c1e;">S/ PEN</b></span>
            </div>

            <form method="POST" action="{{ route('soporte.finanzas.pagos.store') }}" autocomplete="off" spellcheck="false" style="padding:24px;display:grid;gap:18px;">
                @csrf
                <input type="hidden" name="moneda" value="PEN">

                <div style="display:grid;gap:16px;grid-template-columns:1fr;">
                    <div style="display:grid;gap:16px;grid-template-columns:1fr 1fr;">
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">Paciente</label>
                            <select name="paciente_id" required class="input-ghost" style="padding:10px 14px;width:100%;">
                                <option value="" selected disabled>&mdash; Seleccione &mdash;</option>
                                @foreach ($pacientes as $p)
                                    <option value="{{ $p->id }}">{{ $p->label }}</option>
                                @endforeach
                            </select>
                            @error('paciente_id')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">Fecha</label>
                            <input type="date" name="fecha" value="{{ now()->toDateString() }}" required class="input-ghost" style="padding:10px 14px;width:100%;">
                            @error('fecha')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div style="display:grid;gap:16px;grid-template-columns:1fr 1fr;">
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">Documento</label>
                            <select name="documento_tipo" required class="input-ghost" style="padding:10px 14px;width:100%;">
                                <option value="boleta">Boleta</option>
                                <option value="factura">Factura</option>
                                <option value="recibo">Recibo</option>
                            </select>
                            @error('documento_tipo')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">N&deg; Documento (opcional)</label>
                            <input type="text" name="documento_numero" maxlength="30" placeholder="Ejem: B001-12345" class="input-ghost" style="padding:10px 14px;width:100%;">
                            @error('documento_numero')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div style="display:grid;gap:16px;grid-template-columns:1fr 1fr;">
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">Concepto</label>
                            <input type="text" name="concepto" maxlength="120" required placeholder="Pago de consulta / Tratamiento X" class="input-ghost" style="padding:10px 14px;width:100%;">
                            @error('concepto')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">Monto (S/)</label>
                            <input type="number" step="0.01" min="0.10" name="monto" required placeholder="0.00" class="input-ghost" style="padding:10px 14px;width:100%;">
                            @error('monto')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div style="display:grid;gap:16px;grid-template-columns:1fr 1fr;">
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">Medio de pago</label>
                            <select name="medio_pago" required class="input-ghost" style="padding:10px 14px;width:100%;">
                                <option value="" selected disabled>&mdash; Seleccione &mdash;</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="yape">Yape</option>
                                <option value="plin">Plin</option>
                            </select>
                            @error('medio_pago')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">N&deg; de operaci&oacute;n (si aplica)</label>
                            <input type="text" name="numero_operacion" maxlength="40" placeholder="ID transacci&oacute;n / voucher" class="input-ghost" style="padding:10px 14px;width:100%;">
                            @error('numero_operacion')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div style="display:grid;gap:16px;grid-template-columns:1fr 1fr;">
                        <div>
                            <label style="display:block;color:#43474f;font-size:0.9rem;font-weight:600;margin-bottom:6px;">Observaci&oacute;n</label>
                            <input type="text" name="observacion" maxlength="255" placeholder="Nota interna (opcional)" class="input-ghost" style="padding:10px 14px;width:100%;">
                            @error('observacion')
                                <div style="color:#93000a;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div></div>
                    </div>

                    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
                        <x-secondary-button type="button" onclick="window.location='{{ route('soporte.finanzas.index') }}'" style="display:inline-flex;align-items:center;gap:6px;">
                            <x-icon name="cancelar" style="width:16px;height:16px;" />
                            Cancelar
                        </x-secondary-button>
                        <x-primary-button type="submit" style="display:inline-flex;align-items:center;gap:6px;">
                            <x-icon name="verificar" style="width:16px;height:16px;" />
                            Guardar pago
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </x-glass-card>
    </div>
@endsection
