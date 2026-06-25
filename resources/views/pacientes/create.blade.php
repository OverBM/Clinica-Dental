@extends('layouts.app')

@section('titulo', 'Nuevo paciente')

@section('contenido')
    <style>
        .form-wrap {
            max-width: 1050px;
            margin: 26px auto 60px;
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
        .col-6 { grid-column: span 6; }
        .col-4 { grid-column: span 4; }
        .col-3 { grid-column: span 3; }
        .col-1 { grid-column: span 1; }
        @media (max-width:768px) {
            .col-6, .col-4, .col-3, .col-1 { grid-column: span 12; }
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
        input[type="date"].input-ghost {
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
            margin-top: 6px;
            font-family: 'Inter', sans-serif;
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
        }
        .inline-badge.good {
            border-color: #16a34a;
            color: #166534;
            background: #f0fdf4;
        }
        .inline-badge.bad {
            border-color: #dc2626;
            color: #991b1b;
            background: #fef2f2;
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
        .hidden-xs { display: inline-block; }
        .visible-md-table-cell { display: table-cell; }
        @media (max-width:768px) {
            .hidden-xs { display: none; }
        }
    </style>

    <div class="form-wrap">
        <div class="form-header" style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <div class="breadcrumb">Pacientes / Nuevo</div>
                <h1>Registrar nuevo paciente</h1>
                <p>Completa la informacion. Podras editarla mas adelante.</p>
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
                <div style="display:flex; align-items:center; gap:8px;">
                    <x-icon name="cancelar" class="icono-svg" style="width:18px;height:18px;color:#dc2626;" />
                    <span>Corrige los errores marcados.</span>
                </div>
            </div>
        @endif

        <x-glass-card>
            <form method="POST" action="{{ route('pacientes.store') }}" id="formPaciente" autocomplete="off">
                @csrf

                <div class="grid-form">
                    <div class="col-4">
                        <div class="form-group">
                            <label for="dni">DNI</label>
                            <input id="dni" name="dni" maxlength="8" inputmode="numeric" placeholder="00000000" required
                                value="{{ old('dni') }}" class="input-ghost" aria-label="DNI 8 digitos">
                            @error('dni')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                            <div class="field-hint"><span id="dniBadge" class="inline-badge">Ingresa 8 digitos</span></div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label for="telefono">Telefono</label>
                            <input id="telefono" name="telefono" maxlength="9" inputmode="numeric" placeholder="Ej: 987654321"
                                value="{{ old('telefono') }}" class="input-ghost" aria-label="Telefono 9 digitos">
                            @error('telefono')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                            <div class="field-hint"><span id="telBadge" class="inline-badge">Ingresa 9 digitos</span></div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input id="email" type="email" name="email" placeholder="correo@dominio.com"
                                value="{{ old('email') }}" class="input-ghost" aria-label="Correo electronico">
                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label for="nombre">Nombres</label>
                            <input id="nombre" name="nombre" required value="{{ old('nombre') }}" class="input-ghost" aria-label="Nombres del paciente">
                            @error('nombre')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label for="apellido">Apellidos</label>
                            <input id="apellido" name="apellido" required value="{{ old('apellido') }}" class="input-ghost" aria-label="Apellidos del paciente">
                            @error('apellido')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="fecha_nacimiento">Fecha de nacimiento</label>
                            <input id="fecha_nacimiento" type="date" name="fecha_nacimiento"
                                value="{{ old('fecha_nacimiento') }}" class="input-ghost" aria-label="Fecha de nacimiento">
                            @error('fecha_nacimiento')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="sexo">Sexo</label>
                            <select id="sexo" name="sexo" class="input-ghost" aria-label="Selecciona sexo">
                                <option value="">Selecciona...</option>
                                <option value="M" @selected(old('sexo') === 'M')>Masculino</option>
                                <option value="F" @selected(old('sexo') === 'F')>Femenino</option>
                                <option value="O" @selected(old('sexo') === 'O')>Otro</option>
                            </select>
                            @error('sexo')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </x-section>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-4">
                        <div class="form-group">
                            <label for="provincia">Provincia</label>
                            <select id="provincia" name="provincia" required class="input-ghost" aria-label="Selecciona provincia">
                                <option value="">Selecciona provincia...</option>
                                <option value="Huancayo" @selected(old('provincia') === 'Huancayo')>Huancayo</option>
                                <option value="Jauja" @selected(old('provincia') === 'Jauja')>Jauja</option>
                            </select>
                            @error('provincia')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label for="distrito">Distrito</label>
                            <select id="distrito" name="distrito" class="input-ghost" required {{ old('provincia') ? '' : 'disabled' }} aria-label="Selecciona distrito">
                                @if (old('provincia'))
                                    <option value="">Selecciona distrito...</option>
                                    <option value="{{ old('distrito') }}" selected>{{ old('distrito') }}</option>
                                @else
                                    <option value="">Primero elige provincia...</option>
                                @endif
                            </select>
                            @error('distrito')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="form-group">
                            <label for="calle">Calle / Jr. / Av.</label>
                            <input id="calle" name="calle" placeholder="Ej: Av. Real" value="{{ old('calle') }}" class="input-ghost" aria-label="Calle o avenida">
                            @error('calle')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-1">
                        <div class="form-group">
                            <label for="numero">N°</label>
                            <input id="numero" name="numero" placeholder="123" value="{{ old('numero') }}" class="input-ghost" aria-label="Numero de domicilio">
                            @error('numero')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </x-section>

                <div class="actions-row">
                    <x-secondary-button type="button" onclick="window.location='{{ route('dashboard') }}'">
                        Cancelar
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        <x-icon name="verificar" class="icono-svg" style="width:18px;height:18px;" />
                        Guardar paciente
                    </x-primary-button>
                </div>
            </form>
        </x-glass-card>
    </div>

    <script>
        const distritos = {
            "Huancayo": ["Huancayo", "Chilca", "El Tambo", "Chupuro", "Cullhuas", "Hualhuas", "Huancan", "Pariahuanca",
                "Pilcomayo", "Pucara", "Quilcas", "Sano", "Sapallanga", "Viques"
            ],
            "Jauja": ["Jauja", "Apata", "Ataura", "El Mantaro", "Huamali", "Huertas", "Marco", "Masma", "Molinos",
                "Monobamba", "Muqui", "Paca", "Paccha", "Parco", "Ricran", "San Lorenzo", "Sincos", "Tunan Marca",
                "Yauli", "Yauyos"
            ]
        };

        const selProv = document.getElementById('provincia');
        const selDist = document.getElementById('distrito');

        function fillDistritos(prov, selected = '') {
            selDist.innerHTML = '';
            if (!prov) {
                selDist.disabled = true;
                selDist.innerHTML = '<option value="">Primero elige provincia...</option>';
                return;
            }
            selDist.disabled = false;
            selDist.innerHTML = '<option value="">Selecciona distrito...</option>';
            (distritos[prov] || []).forEach(d => {
                const o = document.createElement('option');
                o.value = o.textContent = d;
                if (selected && selected === d) o.selected = true;
                selDist.appendChild(o);
            });
        }

        @if (old('provincia'))
            fillDistritos(@json(old('provincia')), @json(old('distrito')));
        @endif

        selProv.addEventListener('change', () => {
            fillDistritos(selProv.value, '');
        });

        const dni = document.getElementById('dni');
        const tel = document.getElementById('telefono');
        const dniBadge = document.getElementById('dniBadge');
        const telBadge = document.getElementById('telBadge');

        function updateDniBadge() {
            const len = (dni.value || '').replace(/\D/g, '').length;
            dniBadge.textContent = len === 8 ? 'DNI correcto' : 'Faltan digitos (' + (8 - len) + ')';
            dniBadge.className = 'inline-badge ' + (len === 8 ? 'good' : 'bad');
        }

        function updateTelBadge() {
            const len = (tel.value || '').replace(/\D/g, '').length;
            telBadge.textContent = len === 9 ? 'Telefono valido' : 'Faltan digitos (' + (9 - len) + ')';
            telBadge.className = 'inline-badge ' + (len === 9 ? 'good' : 'bad');
        }

        dni.addEventListener('input', () => {
            dni.value = dni.value.replace(/\D/g, '').slice(0, 8);
            updateDniBadge();
        });
        tel.addEventListener('input', () => {
            tel.value = tel.value.replace(/\D/g, '').slice(0, 9);
            updateTelBadge();
        });

        updateDniBadge();
        updateTelBadge();

        document.getElementById('formPaciente').addEventListener('submit', e => {
            const errs = [];
            if ((dni.value || '').length !== 8) errs.push('El DNI debe tener 8 digitos.');
            if (tel.value && (tel.value || '').length !== 9) errs.push('El telefono debe tener 9 digitos.');
            if (errs.length) {
                e.preventDefault();
                alert('No se puede guardar:\n\n' + errs.join('\n'));
            }
        });
    </script>
@endsection
