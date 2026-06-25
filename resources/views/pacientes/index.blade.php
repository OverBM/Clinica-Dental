@extends('layouts.app')
@section('titulo', 'Pacientes - Clinical Excellence')
@section('titulo_panel', 'Pacientes')

@section('contenido')

{{-- Header --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-sm font-label text-on-surface-variant">Gestión Clínica / Pacientes</p>
        <h1 class="text-4xl font-extrabold tracking-tight text-primary">Registro de pacientes</h1>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full border border-primary text-primary font-bold text-sm hover:bg-primary hover:text-white transition-all">
            <x-icon name="dashboard" class="text-sm"></x-icon>
            Volver al Panel
        </a>
    </div>
</div>

{{-- Search + New --}}
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/10 mb-8">
    <div class="flex items-center gap-4 flex-wrap">
        <form action="{{ route('pacientes.index') }}" method="GET" class="flex-1 flex gap-3 min-w-[200px]">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por DNI, nombre, teléfono, email, provincia o distrito..."
                       class="w-full bg-surface-container-high/50 border-none rounded-full py-3.5 pl-12 pr-4 text-sm placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary transition-all">
                <x-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/40"></x-icon>
            </div>
            <button type="submit" class="px-6 py-3 rounded-full bg-gradient-to-br from-primary to-primary-container text-white font-bold hover:shadow-lg transition-all active:scale-95">
                <x-icon name="search" class="text-sm"></x-icon>
                Buscar
            </button>
        </form>
        <a href="{{ route('pacientes.create') }}" class="px-6 py-3 rounded-full bg-gradient-to-br from-primary to-primary-container text-white font-bold hover:shadow-lg transition-all active:scale-95">
            <x-icon name="person_add" class="text-sm"></x-icon>
            Nuevo paciente
        </a>
    </div>
</div>

{{-- Table --}}
<div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm border border-outline-variant/10">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-primary-container flex items-center justify-center">
                <x-icon name="group" class="text-white"></x-icon>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-primary">Listado de pacientes</h2>
                <p class="text-on-surface-variant text-sm">{{ $pacientes->total() }} registros encontrados</p>
            </div>
        </div>
    </div>

    @if ($pacientes->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 text-center border-2 border-dashed border-outline-variant/30 rounded-2xl bg-surface-container-low/30">
            <div class="relative mb-6">
                <div class="absolute -inset-4 bg-tertiary-fixed/20 rounded-full blur-2xl"></div>
                <x-icon name="group_off" class="text-6xl text-on-tertiary-container relative"></x-icon>
            </div>
            <h3 class="text-xl font-bold text-primary mb-2">No hay pacientes registrados</h3>
            <p class="text-on-surface-variant max-w-sm mb-8">Comience agregando un nuevo paciente al sistema.</p>
            <a href="{{ route('pacientes.create') }}" class="px-8 py-3 rounded-full bg-primary text-white font-bold hover:shadow-lg transition-all active:scale-95">Añadir Paciente</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/20">
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">DNI</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Nombre completo</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider hidden md:table-cell">Teléfono</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider hidden lg:table-cell">Email</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pacientes as $paciente)
                        <tr class="border-b border-outline-variant/10 hover:bg-surface-container-low/50 transition-colors">
                            <td class="px-4 py-4 text-on-surface font-medium">{{ $paciente->dni }}</td>
                            <td class="px-4 py-4">
                                <span class="font-bold text-on-surface">{{ $paciente->apellido }}, {{ $paciente->nombre }}</span>
                            </td>
                            <td class="px-4 py-4 text-on-surface-variant hidden md:table-cell">{{ $paciente->telefono ?? '—' }}</td>
                            <td class="px-4 py-4 text-on-surface-variant hidden lg:table-cell">{{ $paciente->email ?? '—' }}</td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('historias.show', $paciente) }}" class="px-3 py-1.5 rounded-full border border-primary text-primary text-xs font-bold hover:bg-primary hover:text-white transition-all">
                                        <x-icon name="clinical_notes" class="text-sm"></x-icon>
                                        Historia
                                    </a>
                                    <a href="{{ route('pacientes.edit', $paciente) }}" class="px-3 py-1.5 rounded-full border border-primary text-primary text-xs font-bold hover:bg-primary hover:text-white transition-all">
                                        <x-icon name="edit" class="text-sm"></x-icon>
                                        Editar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $pacientes->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection
