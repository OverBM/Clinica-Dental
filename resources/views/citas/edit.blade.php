@extends('layouts.app')

@section('titulo', 'Editar cita')

@section('contenido')
    <style>
        .form-wrap {
            max-width: 1100px;
            margin: 26px auto 70px;
            padding: 0 14px;
        }
        .form-header {
            margin-bottom: 20px;
        }
        .form-header .breadcrumb {
            font-size: 0.85rem;
            color: #737780;
            font-family: 'Inter', sans-serif;
            margin-bottom: 4px;
        }
        .form-header h1 {
            margin: 0;
            font-weight: 800;
            color: #191c1e;
            font-size: clamp(22px, 3.2vw, 32px);
            font-family: 'Manrope', sans-serif;
        }
        .form-header p {
            color: #43474f;
            margin: 6px 0 0;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header-actions img {
            height: 48px;
            width: auto;
        }
        .grid-form {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 14px;
        }
        .col-12 { grid-column: span 12; }
        .col-8 { grid-column: span 8; }
        .col-6 { grid-column: span 6; }
        .col-4 { grid-column: span 4; }
        .col-3 { grid-column: span 3; }
        .col-2 { grid-column: span 2; }
        @media (max-width:768px) {
            .col-8, .col-6, .col-4, .col-3, .col-2 { grid-column: span 12; }
        }
        .form-group { margin-bottom: 0; }
        .form-group label {
            display: block;
            margin: 4px 0 6px;
            color: #191c1e;
            font-weight: 600;
            font-size: 0.92rem;
            font-family: 'Inter', sans-serif;
        }
        .input-ghost {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            background-color: #e6e8ea;
            color: #191c1e;
            border: 1px solid transparent;
            outline: none;
            transition: 0.18s;
            font-family: 'Inter', sans-serif;
            font-size: 0.92rem;
            box-sizing: border-box;
        }
        .input-ghost:focus {
            border-color: #00326b;
            box-shadow: 0 0 0 3px rgba(0, 50, 107, 0.15);
            background-color: #e6e8ea;
        }
        .input-ghost::placeholder {
            color: #737780;
            opacity: 0.8;
        }
        select.input-ghost {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23737780' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 36px;
        }
        input[type="date"].input-ghost,
        input[type="time"].input-ghost {
            color-scheme: light;
            min-height: 46px;
        }
        .field-error {
            color: #dc2626;
            font-size: 0.82rem;
            margin-top: 4px;
            font-family: 'Inter', sans-serif;
        }
        .field-hint {
            color: #737780;
            font-size: 0.78rem;
            margin-top: 6px;
            font-family: 'Inter', sans-serif;
        }
        .actions-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
            justify-content: flex-end;
        }
        .error-alert {
            padding: 14px 18px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 16px;
            font-family: 'Inter', sans-serif;
        }
        .error-alert ul {
            margin: 8px 0 0 18px;
            font-weight: 400;
        }
        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
        }
        .chip {
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.82rem;
            cursor: pointer;
            user-select: none;
            border: 1px solid #d1d5db;
            color: #43474f;
            background: #f3f4f6;
            font-family: 'Inter', sans-serif;
            transition: 0.15s;
        }
        .chip:hover {
            background: #00326b;
            color: #fff;
            border-color: #00326b;
        }
        .hidden-xs { display: inline-block; }
        .visible-md-table-cell { display: table-cell; }
        @media (max-width:768px) {
            .hidden-xs { display: none; }
        }
    </style>

    <div class="form-wrap">
        <div class="form-header" style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <div class="breadcrumb">Citas / Editar</div>
                <h1>Editar cita</h1>
                <p>Actualiza los datos de la cita.</p>
            </div>
            <div class="header-actions">
                <x-secondary-button type="button" onclick="window.location='{{ route('citas.index') }}'">
                    Volver
                </x-secondary-button>
                <img src="/images/logo.png" alt="ArteDental">
            </div>
        </div>

        @if ($errors->any())
            <div class="error-alert">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                    <x-icon name="cancelar" class="icono-svg" style="width:18px;height:18px;color:#dc2626;" />
                    <span>Corrige lo siguiente:</span>
                </div>
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <x-glass-card>
            <form action="{{ route('citas.update', $cita) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')

                <div class="grid-form">
                    <div class="col-8">
                        <div class="form-group">
                            <label>Paciente</label>
                            <select name="paciente_id" required class="input-ghost" aria-label="Selecciona paciente">
                                @foreach ($pacientes as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('paciente_id', $cita->paciente_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->nombre }} {{ $p->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado" class="input-ghost" aria-label="Estado de la cita">
                                <option value="programada" {{ old('estado', $cita->estado) == 'programada' ? 'selected' : '' }}>Programada</option>
                                <option value="atendida" {{ old('estado', $cita->estado) == 'atendida' ? 'selected' : '' }}>Atendida</option>
                                <option value="cancelada" {{ old('estado', $cita->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                    </div>
                </div>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-4">
                        <div class="form-group">
                            <label>Fecha</label>
                            <input type="date" name="fecha" value="{{ old('fecha', $cita->fecha) }}" required class="input-ghost" aria-label="Fecha de la cita">
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Hora inicio</label>
                            <input type="time" name="hora_inicio" value="{{ old('hora_inicio', $cita->hora_inicio) }}" required class="input-ghost" aria-label="Hora de inicio">
                            <div class="chips">
                                @foreach (['08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '15:00', '15:30', '16:00', '16:30'] as $h)
                                    <span class="chip" data-fill="hora_inicio">{{ $h }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Hora fin</label>
                            <input type="time" name="hora_fin" value="{{ old('hora_fin', $cita->hora_fin) }}" required class="input-ghost" aria-label="Hora de fin">
                            <div class="chips">
                                @foreach (['09:00', '09:30', '10:00', '10:30', '11:30', '12:00', '15:30', '16:00', '16:30', '17:00'] as $h)
                                    <span class="chip" data-fill="hora_fin">{{ $h }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </x-section>

                <div class="grid-form" style="margin-top:18px;">
                    <div class="col-8">
                        <div class="form-group">
                            <label>Odontologo (segun disponibilidad)</label>
                            <select name="odontologo_id" id="odontologo_id" required class="input-ghost" aria-label="Selecciona odontologo">
                                @foreach ($odontologos as $o)
                                    <option value="{{ $o->id }}"
                                        {{ old('odontologo_id', $cita->odontologo_id) == $o->id ? 'selected' : '' }}>
                                        {{ $o->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Motivo</label>
                            <input type="text" name="motivo" value="{{ old('motivo', $cita->motivo) }}" class="input-ghost" aria-label="Motivo de la cita">
                        </div>
                    </div>
                </div>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-12">
                        <div class="form-group">
                            <label>Notas</label>
                            <input type="text" name="notas" value="{{ old('notas', $cita->notas) }}" class="input-ghost" aria-label="Notas adicionales">
                        </div>
                    </div>
                </x-section>

                <div class="actions-row">
                    <x-secondary-button type="button" onclick="window.location='{{ route('citas.index') }}'">
                        Cancelar
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        <x-icon name="verificar" class="icono-svg" style="width:18px;height:18px;" />
                        Actualizar cita
                    </x-primary-button>
                </div>
            </form>
        </x-glass-card>
    </div>

    <script>
        document.querySelectorAll('.chip[data-fill]').forEach(ch => {
            ch.addEventListener('click', () => {
                const target = ch.getAttribute('data-fill');
                const input = document.querySelector(`[name="${target}"]`);
                if (input) {
                    input.value = ch.textContent.trim();
                    input.dispatchEvent(new Event('change'));
                }
            });
        });

        async function cargarOdontologosEdit() {
            const fecha = document.querySelector('[name="fecha"]').value;
            const ini = document.querySelector('[name="hora_inicio"]').value;
            const fin = document.querySelector('[name="hora_fin"]').value;
            const sel = document.getElementById('odontologo_id');
            const except_id = '{{ $cita->id }}';

            if (!fecha || !ini || !fin) return;

            try {
                const params = new URLSearchParams({ fecha, hora_inicio: ini, hora_fin: fin, except_id });
                const url = '{{ route('citas.odontologos.disponibles') }}?' + params.toString();

                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const data = await res.json();

                const actual = String('{{ old('odontologo_id', $cita->odontologo_id) }}');
                sel.innerHTML = '';

                if (Array.isArray(data) && data.length) {
                    for (const o of data) {
                        const opt = document.createElement('option');
                        opt.value = o.id;
                        opt.textContent = o.name;
                        if (String(o.id) === actual) opt.selected = true;
                        sel.appendChild(opt);
                    }
                } else {
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = 'No hay odontologos disponibles';
                    sel.appendChild(opt);
                }
            } catch (e) {
                console.error(e);
            }
        }

        document.querySelector('[name="fecha"]').addEventListener('change', cargarOdontologosEdit);
        document.querySelector('[name="hora_inicio"]').addEventListener('change', cargarOdontologosEdit);
        document.querySelector('[name="hora_fin"]').addEventListener('change', cargarOdontologosEdit);

        window.addEventListener('DOMContentLoaded', () => {
            const f = document.querySelector('[name="fecha"]').value;
            const i = document.querySelector('[name="hora_inicio"]').value;
            const x = document.querySelector('[name="hora_fin"]').value;
            if (f && i && x) cargarOdontologosEdit();
        });
    </script>
@endsection
