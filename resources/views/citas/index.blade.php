@extends('layouts.app')
@section('titulo', 'Citas - Clinical Excellence')
@section('titulo_panel', 'Citas')

@section('contenido')

{{-- Header --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-sm font-label text-on-surface-variant">Operativos / Gestión de citas</p>
        <h1 class="text-4xl font-extrabold tracking-tight text-primary">Listado de Citas</h1>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full border border-primary text-primary font-bold text-sm hover:bg-primary hover:text-white transition-all">
            <x-icon name="dashboard" class="text-sm"></x-icon>
            Volver al Panel
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/10 mb-8">
    <form method="GET" class="flex gap-4 items-end flex-wrap">
        <div class="flex-1 min-w-[140px]">
            <label class="block text-sm font-bold text-on-surface mb-1.5">Fecha</label>
            <input type="date" name="fecha" value="{{ request('fecha') }}"
                   class="w-full bg-surface-container-high/50 border-none rounded-full py-3 px-4 text-sm focus:ring-2 focus:ring-primary transition-all">
        </div>
        <div class="flex-1 min-w-[160px]">
            <label class="block text-sm font-bold text-on-surface mb-1.5">Odontólogo</label>
            <select name="odontologo_id"
                    class="w-full bg-surface-container-high/50 border-none rounded-full py-3 px-4 text-sm focus:ring-2 focus:ring-primary transition-all">
                <option value="">(todos)</option>
                @foreach ($odontologos as $o)
                    <option value="{{ $o->id }}" @selected(request('odontologo_id') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[140px]">
            <label class="block text-sm font-bold text-on-surface mb-1.5">Estado</label>
            <select name="estado"
                    class="w-full bg-surface-container-high/50 border-none rounded-full py-3 px-4 text-sm focus:ring-2 focus:ring-primary transition-all">
                <option value="">(todos)</option>
                <option value="programada" @selected(request('estado') === 'programada')>Programada</option>
                <option value="atendida" @selected(request('estado') === 'atendida')>Atendida</option>
                <option value="cancelada" @selected(request('estado') === 'cancelada')>Cancelada</option>
            </select>
        </div>
        <div class="flex gap-3 items-end">
            <button type="submit" class="px-6 py-3 rounded-full bg-gradient-to-br from-primary to-primary-container text-white font-bold hover:shadow-lg transition-all active:scale-95">
                <x-icon name="filter_list" class="text-sm"></x-icon>
                Filtrar
            </button>
            <a href="{{ route('citas.index') }}" class="px-6 py-3 rounded-full border border-primary text-primary font-bold hover:bg-primary hover:text-white transition-all">Limpiar</a>
        </div>
        <a href="{{ route('citas.create') }}" class="px-6 py-3 rounded-full bg-primary text-white font-bold hover:shadow-lg transition-all active:scale-95">
            <x-icon name="add" class="text-sm"></x-icon>
            Programar cita
        </a>
    </form>
</div>

{{-- Session flash --}}
@if (session('ok'))
    <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-outline-variant/10 mb-8 flex items-center gap-3">
        <x-icon name="check_circle" class="text-tertiary-fixed-dim"></x-icon>
        <span class="text-on-surface font-medium">{{ session('ok') }}</span>
    </div>
@endif

{{-- Table --}}
<div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm border border-outline-variant/10">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-primary-container flex items-center justify-center">
                <x-icon name="event" class="text-white"></x-icon>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-primary">Citas programadas</h2>
                <p class="text-on-surface-variant text-sm">{{ $citas->total() }} registros</p>
            </div>
        </div>
    </div>

    @if ($citas->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 text-center border-2 border-dashed border-outline-variant/30 rounded-2xl bg-surface-container-low/30">
            <div class="relative mb-6">
                <div class="absolute -inset-4 bg-tertiary-fixed/20 rounded-full blur-2xl"></div>
                <x-icon name="event_busy" class="text-6xl text-on-tertiary-container relative"></x-icon>
            </div>
            <h3 class="text-xl font-bold text-primary mb-2">No hay citas registradas</h3>
            <p class="text-on-surface-variant max-w-sm mb-8">Comience programando una nueva cita.</p>
            <a href="{{ route('citas.create') }}" class="px-8 py-3 rounded-full bg-primary text-white font-bold hover:shadow-lg transition-all active:scale-95">Programar Cita</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/20">
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Paciente</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider hidden md:table-cell">Odontólogo</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Fecha</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Hora</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Estado</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($citas as $cita)
                        @php
                            $mapaEstados = [
                                'programada' => ['txt' => 'Programada', 'tipo' => 'pendiente'],
                                'checkin'    => ['txt' => 'Check-in',    'tipo' => 'activo'],
                                'atendida'   => ['txt' => 'Atendida',   'tipo' => 'activo'],
                                'cancelada'  => ['txt' => 'Cancelada',  'tipo' => 'inactivo'],
                            ];
                            $estado = $mapaEstados[$cita->estado] ?? ['txt' => $cita->estado, 'tipo' => 'default'];
                        @endphp
                        <tr class="border-b border-outline-variant/10 hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-4 py-4">
                                <span class="font-bold text-on-surface">{{ $cita->paciente?->apellido }}, {{ $cita->paciente?->nombre }}</span>
                            </td>
                            <td class="px-4 py-4 text-on-surface-variant hidden md:table-cell">{{ $cita->odontologo?->name ?? '—' }}</td>
                            <td class="px-4 py-4 text-on-surface">
                                <span class="flex items-center gap-1.5">
                                    <x-icon name="calendar_today" class="text-sm text-on-surface-variant"></x-icon>
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-on-surface">
                                <span class="flex items-center gap-1.5">
                                    <x-icon name="schedule" class="text-sm text-on-surface-variant"></x-icon>
                                    {{ $cita->hora_inicio }} - {{ $cita->hora_fin }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <x-badge type="{{ $estado['tipo'] }}">{{ $estado['txt'] }}</x-badge>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2 flex-wrap">
                                    @if ($cita->estado === 'programada')
                                        <form action="{{ route('citas.checkin', $cita) }}" method="POST" onsubmit="return confirm('Registrar check-in?')" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 rounded-full border border-primary text-primary text-xs font-bold hover:bg-primary hover:text-white transition-all">
                                                <x-icon name="check_circle" class="text-sm"></x-icon>
                                                Check-in
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('citas.atender', $cita) }}" class="px-3 py-1.5 rounded-full bg-primary text-white text-xs font-bold hover:shadow-lg transition-all">
                                        <x-icon name="stethoscope" class="text-sm"></x-icon>
                                        Atender
                                    </a>
                                    <a href="{{ route('citas.edit', $cita) }}" class="px-3 py-1.5 rounded-full border border-primary text-primary text-xs font-bold hover:bg-primary hover:text-white transition-all">
                                        <x-icon name="edit" class="text-sm"></x-icon>
                                        Editar
                                    </a>
                                    @if ($cita->estado !== 'cancelada')
                                        <form action="{{ route('citas.cancel', $cita) }}" method="POST" onsubmit="return confirm('Cancelar esta cita?')" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 rounded-full border border-error text-error text-xs font-bold hover:bg-error hover:text-white transition-all">
                                                <x-icon name="cancel" class="text-sm"></x-icon>
                                                Cancelar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($citas->hasPages())
            <div class="mt-6">
                {{ $citas->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>

@endsection
