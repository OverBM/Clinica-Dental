@extends('layouts.app')

@section('titulo', 'Panel de Control - Clinical Excellence')
@section('titulo_panel', 'Panel Principal')

@section('contenido')

{{-- Greeting & Date --}}
<div class="mb-10 flex justify-between items-end">
    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-primary mb-1">Bienvenido, {{ Auth::user()->name }}</h1>
        <p class="text-on-surface-variant font-medium">Gestione las operaciones de la clínica desde este panel.</p>
    </div>
    <div class="text-right">
        <p class="text-sm font-label uppercase tracking-widest text-outline">Fecha Actual</p>
        <p class="text-lg font-bold text-primary">{{ \Illuminate\Support\Carbon::parse($hoy)->locale('es')->isoFormat('dddd D [de] MMMM [del] YYYY') }}</p>
    </div>
</div>

{{-- Bento Grid Row --}}
<div class="grid grid-cols-12 gap-8 mb-12">

    {{-- Welcome Illustration Card --}}
    <div class="col-span-7 bg-surface-container-lowest rounded-2xl overflow-hidden relative group h-[340px]">
        <div class="absolute inset-0 bg-gradient-to-r from-surface-container-lowest to-transparent z-10 p-10 flex flex-col justify-center">
            <span class="inline-block px-3 py-1 bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-black uppercase tracking-tighter rounded-full mb-4 w-fit">Resumen Clínico</span>
            <h3 class="text-2xl font-bold text-primary mb-4 leading-tight max-w-xs">Optimice la atención de sus pacientes hoy</h3>
            <p class="text-on-surface-variant max-w-xs mb-8">Usted tiene {{ $citasHoy->count() }} citas programadas para hoy. El equipo médico está operando al 85% de capacidad.</p>
            <a href="{{ route('citas.index') }}" class="w-fit text-primary font-bold flex items-center gap-2 group-hover:gap-4 transition-all">
                Ver estadísticas completas
                <x-icon name="arrow_forward"></x-icon>
            </a>
        </div>
        <div class="absolute right-0 top-0 bottom-0 w-1/2 flex items-center justify-center opacity-60 pointer-events-none">
            <div style="width:200px; height:200px;">
                <x-tooth-3d color="#00326b" :rotacion="true"></x-tooth-3d>
            </div>
        </div>
    </div>

    {{-- Quick Actions Card --}}
    <div class="col-span-5 bg-tertiary text-white rounded-2xl p-8 flex flex-col justify-between shadow-xl shadow-tertiary/10">
        <div>
            <div class="flex items-center gap-3 mb-6">
                <x-icon name="grid_view" class="text-tertiary-fixed"></x-icon>
                <h3 class="text-xl font-bold">Acciones rápidas</h3>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-8">
                <a href="{{ route('pacientes.create') }}" class="flex items-center gap-3 bg-white/10 hover:bg-white/20 p-4 rounded-xl transition-all active:scale-95 group">
                    <x-icon name="person_add" class="text-tertiary-fixed-dim"></x-icon>
                    <span class="font-bold text-sm">Nuevo paciente</span>
                </a>
                <a href="{{ route('citas.create') }}" class="flex items-center gap-3 bg-white/10 hover:bg-white/20 p-4 rounded-xl transition-all active:scale-95 group">
                    <x-icon name="calendar_today" class="text-tertiary-fixed-dim"></x-icon>
                    <span class="font-bold text-sm">Programar cita</span>
                </a>
                <a href="{{ route('pacientes.index') }}" class="flex items-center gap-3 bg-white/10 hover:bg-white/20 p-4 rounded-xl transition-all active:scale-95 group">
                    <x-icon name="history_edu" class="text-tertiary-fixed-dim"></x-icon>
                    <span class="font-bold text-sm">Historia clínica</span>
                </a>
                <a href="{{ route('soporte.finanzas.pagos.create') }}" class="flex items-center gap-3 bg-white/10 hover:bg-white/20 p-4 rounded-xl transition-all active:scale-95 group">
                    <x-icon name="payments" class="text-tertiary-fixed-dim"></x-icon>
                    <span class="font-bold text-sm">Registrar pago</span>
                </a>
            </div>
        </div>
        <div class="relative">
            <form action="{{ route('pacientes.index') }}" method="GET">
                <input name="search" type="text" placeholder="Buscar paciente por nombre o DNI..."
                       class="w-full bg-white/5 border-none rounded-full py-4 pl-12 pr-4 text-sm placeholder-white/40 focus:ring-2 focus:ring-tertiary-fixed transition-all">
                <x-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/50"></x-icon>
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-5 py-2 bg-tertiary-fixed text-on-tertiary-fixed font-bold rounded-full text-xs hover:brightness-110 transition-all">
                    Buscar
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Citas de Hoy --}}
<div class="bg-surface-container-lowest rounded-3xl p-10 shadow-sm border border-outline-variant/10">
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-primary-container flex items-center justify-center">
                <x-icon name="event_available" class="text-white"></x-icon>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-primary">Citas de hoy</h2>
                <p class="text-on-surface-variant text-sm">{{ \Illuminate\Support\Carbon::parse($hoy)->locale('es')->isoFormat('dddd D [de] MMMM') }}</p>
            </div>
        </div>
        <div class="px-4 py-1.5 bg-surface-container-low rounded-full">
            <span class="text-sm font-bold text-on-surface-variant">{{ $citasHoy->count() }} registros</span>
        </div>
    </div>

    @if ($citasHoy->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 text-center border-2 border-dashed border-outline-variant/30 rounded-2xl bg-surface-container-low/30">
            <div class="relative mb-6">
                <div class="absolute -inset-4 bg-tertiary-fixed/20 rounded-full blur-2xl"></div>
                <x-icon name="calendar_month" class="text-6xl text-on-tertiary-container relative"></x-icon>
            </div>
            <h3 class="text-xl font-bold text-primary mb-2">No hay citas registradas</h3>
            <p class="text-on-surface-variant max-w-sm mb-8">Tómese un momento para revisar los reportes clínicos pendientes o actualizar la base de datos de pacientes.</p>
            <div class="flex gap-4">
                <a href="{{ route('citas.index') }}" class="px-8 py-3 rounded-full bg-surface-container-highest text-primary font-bold hover:bg-surface-container-high transition-all">Ver Historial</a>
                <a href="{{ route('citas.create') }}" class="px-8 py-3 rounded-full bg-primary text-white font-bold hover:shadow-lg transition-all active:scale-95">Añadir Cita</a>
            </div>
        </div>
    @else
        <x-table>
            <thead>
                <tr class="border-b border-outline-variant/20">
                    <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Hora</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Paciente</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider hidden md:table-cell">Odontólogo</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Estado</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($citasHoy as $cita)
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
                            <span class="flex items-center gap-2 text-on-surface font-medium">
                                <x-icon name="schedule" class="text-sm text-on-surface-variant"></x-icon>
                                {{ $cita->hora_inicio }} - {{ $cita->hora_fin }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-on-surface font-medium">{{ $cita->paciente?->apellido }}, {{ $cita->paciente?->nombre }}</td>
                        <td class="px-4 py-4 text-on-surface-variant hidden md:table-cell">{{ $cita->odontologo?->name }}</td>
                        <td class="px-4 py-4">
                            <x-badge type="{{ $estado['tipo'] }}">{{ $estado['txt'] }}</x-badge>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex gap-2">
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
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    @endif
</div>

@endsection
