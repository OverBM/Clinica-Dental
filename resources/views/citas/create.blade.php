@extends('layouts.app')

@section('titulo', 'Programar cita')

@section('contenido')
    @php
        $odoMeta = collect($odontologos ?? [])->map(
            fn($o) => [
                'id' => $o->id,
                'name' => $o->name ?? ($o->nombres ?? ''),
                'turno' => $o->turno ?? null,
                'ayudante' => $o->ayudante ?? null,
            ],
        );
    @endphp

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
        .odo-card {
            padding: 14px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
        }
        .odo-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        .inline-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            border: 1px solid #d1d5db;
            color: #43474f;
            background: #f3f4f6;
            font-family: 'Inter', sans-serif;
        }
        .hint-danger {
            color: #dc2626;
            font-size: 0.82rem;
            margin-top: 6px;
            font-family: 'Inter', sans-serif;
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
                <div class="breadcrumb">Citas / Nueva</div>
                <h1>Programar cita</h1>
                <p>Elige al paciente, fecha y horas. Te mostraremos los odontologos disponibles.</p>
            </div>
            <div class="header-actions">
                <x-secondary-button type="button" onclick="window.location='{{ route('dashboard') }}'">
                    Volver al Panel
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
            <form method="POST" action="{{ route('citas.store') }}" id="formCita" autocomplete="off">
                @csrf

                <div class="grid-form">
                    <div class="col-8">
                        <div class="form-group">
                            <label>Paciente</label>
                            <select name="paciente_id" required class="input-ghost" aria-label="Selecciona paciente">
                                <option value="">Seleccione...</option>
                                @foreach ($pacientes as $p)
                                    <option value="{{ $p->id }}" @selected(old('paciente_id') == $p->id)>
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
                                <option value="programada" @selected(old('estado') == 'programada')>Programada</option>
                                <option value="atendida" @selected(old('estado') == 'atendida')>Atendida</option>
                                <option value="cancelada" @selected(old('estado') == 'cancelada')>Cancelada</option>
                            </select>
                        </div>
                    </div>
                </div>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-4">
                        <div class="form-group">
                            <label>Fecha</label>
                            <input type="date" name="fecha" value="{{ old('fecha') }}" required class="input-ghost" aria-label="Fecha de la cita">
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Hora inicio</label>
                            <input type="time" name="hora_inicio" value="{{ old('hora_inicio') }}" required class="input-ghost" aria-label="Hora de inicio">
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
                            <input type="time" name="hora_fin" value="{{ old('hora_fin') }}" required class="input-ghost" aria-label="Hora de fin">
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
                                <option value="">Selecciona fecha y horas...</option>
                            </select>
                            <div id="ayudantes_box" class="field-hint"></div>
                            <div id="odonto_hint" class="hint-danger"></div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="odo-card">
                            <div class="odo-row">
                                <span class="inline-badge">
                                    <x-icon name="reloj" class="icono-svg" style="width:14px;height:14px;" />
                                    Turno: <strong id="turnoTxt" style="margin-left:3px;">&mdash;</strong>
                                </span>
                                <span class="inline-badge">
                                    <x-icon name="usuario" class="icono-svg" style="width:14px;height:14px;" />
                                    Ayudante: <strong id="ayudanteTxt" style="margin-left:3px;">&mdash;</strong>
                                </span>
                            </div>
                            <div class="field-hint" style="margin-top:8px; font-size:0.78rem;">
                                Se completa cuando elijas un odontologo.
                            </div>
                        </div>
                    </div>
                </div>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Motivo</label>
                            <input type="text" name="motivo" value="{{ old('motivo') }}"
                                placeholder="Ej: Control, limpieza, tratamiento..." class="input-ghost" aria-label="Motivo de la cita">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label>Notas</label>
                            <input type="text" name="notas" value="{{ old('notas') }}"
                                placeholder="Comentarios para la atencion" class="input-ghost" aria-label="Notas adicionales">
                        </div>
                    </div>
                </x-section>

                <div class="actions-row">
                    <x-secondary-button type="button" onclick="window.location='{{ route('dashboard') }}'">
                        Cancelar
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        <x-icon name="verificar" class="icono-svg" style="width:18px;height:18px;" />
                        Guardar cita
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

        async function cargarOdontologos() {
            const fecha = document.querySelector('[name="fecha"]').value;
            const ini = document.querySelector('[name="hora_inicio"]').value;
            const fin = document.querySelector('[name="hora_fin"]').value;
            const sel = document.getElementById('odontologo_id');
            const ayudB = document.getElementById('ayudantes_box');
            const hint = document.getElementById('odonto_hint');

            ayudB.textContent = '';
            hint.textContent = '';

            if (!fecha || !ini || !fin) {
                sel.innerHTML = '<option value="">Selecciona fecha y horas...</option>';
                return;
            }

            sel.innerHTML = '<option value="">Buscando disponibles...</option>';

            try {
                const params = new URLSearchParams({ fecha, inicio: ini, fin });
                const url = '{{ route('citas.odontologos.disponibles') }}?' + params.toString();

                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                });

                const raw = await res.text();
                let data = null;
                try { data = JSON.parse(raw); } catch { data = null; }

                if (!res.ok) {
                    const msg = (data && (data.message || data.error)) ? (data.message || data.error) : 'Error al cargar disponibles';
                    sel.innerHTML = '<option value="">Error al cargar disponibles</option>';
                    hint.textContent = msg;
                    return;
                }

                if (!Array.isArray(data) || data.length === 0) {
                    sel.innerHTML = '<option value="">No hay odontologos disponibles</option>';
                    return;
                }

                sel.innerHTML = '<option value="">Seleccione...</option>';
                let any = false;

                data.forEach(row => {
                    const labelBase = row.name ?? row.nombre ?? ('Odontologo ' + row.id);
                    const labelAs = row.asistentes?.length ? ' - Asist.: ' + row.asistentes.join(', ') : '';
                    const opt = document.createElement('option');
                    opt.value = row.id;
                    if (row.disponible) {
                        opt.textContent = labelBase + labelAs;
                        any = true;
                    } else {
                        opt.textContent = labelBase + ' - (No disponible: ' + row.motivo + ')';
                        opt.disabled = true;
                    }
                    sel.appendChild(opt);
                });

                if (!any) {
                    hint.textContent = 'No hay odontologos disponibles para ese rango. Prueba otra hora o fecha.';
                }

                sel.onchange = () => {
                    const selRow = data.find(d => String(d.id) === String(sel.value));
                    ayudB.textContent = selRow && selRow.asistentes?.length ?
                        'Asistente(s) asignado(s): ' + selRow.asistentes.join(', ') :
                        '';
                };

                sel.dispatchEvent(new Event('change'));
            } catch (e) {
                console.error(e);
                sel.innerHTML = '<option value="">Error al cargar disponibles</option>';
                hint.textContent = 'No se pudo cargar la disponibilidad.';
            }
        }

        document.querySelector('[name="fecha"]').addEventListener('change', cargarOdontologos);
        document.querySelector('[name="hora_inicio"]').addEventListener('change', cargarOdontologos);
        document.querySelector('[name="hora_fin"]').addEventListener('change', cargarOdontologos);

        const ODO_META = @json($odoMeta);
        const metaById = (id) => ODO_META.find(x => String(x.id) === String(id));
        const selOdo = document.getElementById('odontologo_id');
        const turnoTxt = document.getElementById('turnoTxt');
        const ayudanteTxt = document.getElementById('ayudanteTxt');

        selOdo.addEventListener('change', () => {
            const meta = metaById(selOdo.value);
            turnoTxt.textContent = meta?.turno ?? '—';
            ayudanteTxt.textContent = meta?.ayudante ?? '—';
        });

        document.getElementById('formCita').addEventListener('submit', (e) => {
            const ini = document.querySelector('[name="hora_inicio"]').value;
            const fin = document.querySelector('[name="hora_fin"]').value;
            if (ini && fin && fin <= ini) {
                e.preventDefault();
                alert('La hora fin debe ser mayor que la hora inicio.');
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            const f = document.querySelector('[name="fecha"]').value;
            const i = document.querySelector('[name="hora_inicio"]').value;
            const x = document.querySelector('[name="hora_fin"]').value;
            if (f && i && x) cargarOdontologos();
        });
    </script>
@endsection
