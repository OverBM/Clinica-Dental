@extends('layouts.app')
@section('titulo', 'Pagos registrados')

@section('contenido')
    <div class="py-8" style="max-width:1200px;margin:0 auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h1 style="margin:0;font-size:1.5rem;font-weight:800;color:#191c1e;display:flex;align-items:center;gap:10px;">
                <x-icon name="pago" style="width:28px;height:28px;color:#00326b;" />
                Pagos Registrados
            </h1>
            <a href="{{ route('dashboard') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9999px;background:#43474f;color:#fff;font-weight:600;font-size:0.85rem;text-decoration:none;">
                <x-icon name="salir" style="width:14px;height:14px;" />
                Volver al Panel
            </a>
        </div>

        <x-glass-card class="p-4">
            <form method="GET" action="{{ route('soporte.finanzas.pagos.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
                <input type="text" name="paciente" placeholder="Buscar paciente..." value="{{ request('paciente') }}" class="input-ghost" style="padding:10px 14px;flex:1;min-width:160px;">
                <input type="date" name="desde" value="{{ request('desde') }}" class="input-ghost" style="padding:10px 14px;">
                <input type="date" name="hasta" value="{{ request('hasta') }}" class="input-ghost" style="padding:10px 14px;">
                <x-primary-button type="submit" style="display:inline-flex;align-items:center;gap:6px;">
                    <x-icon name="buscar" style="width:16px;height:16px;" />
                    Filtrar
                </x-primary-button>
                <a href="{{ route('soporte.finanzas.pagos.index') }}" style="display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:9999px;background:transparent;color:#93000a;font-weight:600;font-size:0.85rem;text-decoration:none;border:2px solid rgba(186,26,26,0.2);">
                    <x-icon name="cancelar" style="width:16px;height:16px;" />
                    Limpiar
                </a>
            </form>

            <x-table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Paciente</th>
                        <th class="d-none d-sm-table-cell">DNI</th>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th class="d-none d-md-table-cell">Medio</th>
                        <th class="d-none d-sm-table-cell">Fecha</th>
                        <th class="d-none d-md-table-cell">Registrado por</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pagos as $pago)
                        <tr>
                            <td style="color:#737780;">{{ $loop->iteration }}</td>
                            <td>
                                <strong style="color:#191c1e;">{{ $pago->paciente?->apellidos ?? ($pago->paciente?->apellido ?? '') }},
                                {{ $pago->paciente?->nombres ?? ($pago->paciente?->nombre ?? '') }}</strong><br>
                                <span style="color:#737780;font-size:0.8rem;">ID: {{ $pago->paciente?->id ?? '&mdash;' }}</span>
                            </td>
                            <td class="d-none d-sm-table-cell" style="color:#43474f;">{{ $pago->paciente?->dni ?? '&mdash;' }}</td>
                            <td style="color:#43474f;">{{ $pago->concepto }}</td>
                            <td><strong style="color:#00326b;">S/ {{ number_format($pago->monto, 2) }}</strong></td>
                            <td class="d-none d-md-table-cell" style="color:#43474f;">{{ ucfirst($pago->medio_pago) }}</td>
                            <td class="d-none d-sm-table-cell" style="color:#737780;">{{ $pago->fecha->format('d/m/Y') }}</td>
                            <td class="d-none d-md-table-cell" style="color:#43474f;">{{ $pago->usuario?->name ?? '&mdash;' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;color:#737780;padding:32px;">
                                <x-icon name="nota" style="width:24px;height:24px;margin:0 auto 8px;display:block;color:#737780;" />
                                No hay pagos registrados
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table>

            <div style="margin-top:20px;">
                {{ $pagos->withQueryString()->links() }}
            </div>
        </x-glass-card>
    </div>
@endsection
