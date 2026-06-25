@extends('layouts.app')

@section('titulo', 'Editar paciente')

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
        .actions-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
            justify-content: flex-end;
        }
        .alert-success {
            position: fixed;
            top: 30px;
            right: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #16a34a;
            color: #fff;
            font-weight: 700;
            padding: 14px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(22, 163, 74, 0.4);
            animation: slideIn 0.6s ease, fadeOut 4s 2.8s forwards;
            z-index: 9999;
            font-family: 'Inter', sans-serif;
        }
        @keyframes slideIn {
            from { transform: translateX(150%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            to { opacity: 0; transform: translateX(150%); }
        }
        .hidden-xs { display: inline-block; }
        .visible-md-table-cell { display: table-cell; }
        @media (max-width:768px) {
            .hidden-xs { display: none; }
        }
    </style>

    @if (session('ok'))
        <div class="alert-success">
            <x-icon name="verificar" class="icono-svg" style="width:20px;height:20px;" />
            {{ session('ok') }}
        </div>
    @endif

    <div class="form-wrap">
        <div class="form-header" style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <div class="breadcrumb">Pacientes / Editar</div>
                <h1>Editar paciente</h1>
                <p>Actualiza la informacion del paciente.</p>
            </div>
            <div class="header-actions">
                <x-secondary-button type="button" onclick="window.location='{{ route('pacientes.index') }}'">
                    Volver
                </x-secondary-button>
                <img src="/images/logo.png" alt="ArteDental">
            </div>
        </div>

        <x-glass-card>
            <form method="POST" action="{{ route('pacientes.update', $paciente) }}" autocomplete="off">
                @csrf @method('PUT')

                <div class="grid-form">
                    <div class="col-4">
                        <div class="form-group">
                            <label>DNI</label>
                            <input name="dni" maxlength="8" value="{{ old('dni', $paciente->dni) }}" required class="input-ghost" aria-label="DNI 8 digitos">
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label>Telefono</label>
                            <input name="telefono" maxlength="9" value="{{ old('telefono', $paciente->telefono) }}" class="input-ghost" aria-label="Telefono 9 digitos">
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label>Email</label>
                            <input name="email" type="email" value="{{ old('email', $paciente->email) }}" class="input-ghost" aria-label="Correo electronico">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label>Nombres</label>
                            <input name="nombre" value="{{ old('nombre', $paciente->nombre) }}" required class="input-ghost" aria-label="Nombres del paciente">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Apellidos</label>
                            <input name="apellido" value="{{ old('apellido', $paciente->apellido) }}" required class="input-ghost" aria-label="Apellidos del paciente">
                        </div>
                    </div>
                </div>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Fecha de nacimiento</label>
                            <input type="date" name="fecha_nacimiento"
                                value="{{ old('fecha_nacimiento', optional($paciente->fecha_nacimiento)->format('Y-m-d')) }}" class="input-ghost" aria-label="Fecha de nacimiento">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Sexo</label>
                            <select name="sexo" class="input-ghost" aria-label="Selecciona sexo">
                                @php $sx = old('sexo', $paciente->sexo); @endphp
                                <option value="">Selecciona...</option>
                                <option value="M" {{ $sx === 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ $sx === 'F' ? 'selected' : '' }}>Femenino</option>
                                <option value="O" {{ $sx === 'O' ? 'selected' : '' }}>Otro</option>
                            </select>
                        </div>
                    </div>
                </x-section>

                <x-section class="grid-form" style="margin-top:18px;">
                    <div class="col-4">
                        <div class="form-group">
                            <label>Provincia</label>
                            <select id="provincia" name="provincia" class="input-ghost" aria-label="Selecciona provincia">
                                @php $prov = old('provincia', $paciente->provincia); @endphp
                                <option value="">Selecciona provincia...</option>
                                <option value="Huancayo" {{ $prov === 'Huancayo' ? 'selected' : '' }}>Huancayo</option>
                                <option value="Jauja" {{ $prov === 'Jauja' ? 'selected' : '' }}>Jauja</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <label>Distrito</label>
                            <select id="distrito" name="distrito" class="input-ghost" {{ $prov ? '' : 'disabled' }} aria-label="Selecciona distrito">
                                <option value="">{{ $prov ? 'Selecciona distrito...' : 'Primero elige provincia...' }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-3">
                        <div class="form-group">
                            <label>Calle / Jr. / Av.</label>
                            <input name="calle" value="{{ old('calle', $paciente->calle) }}" placeholder="Ej: Av. Real" class="input-ghost" aria-label="Calle o avenida">
                        </div>
                    </div>

                    <div class="col-1">
                        <div class="form-group">
                            <label>N°</label>
                            <input name="numero" value="{{ old('numero', $paciente->numero) }}" placeholder="123" class="input-ghost" aria-label="Numero de domicilio">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label>Direccion</label>
                            <input name="direccion" value="{{ old('direccion', $paciente->direccion) }}" class="input-ghost" aria-label="Direccion completa">
                        </div>
                    </div>
                </x-section>

                <div class="actions-row">
                    <x-secondary-button type="button" onclick="window.location='{{ route('pacientes.index') }}'">
                        Cancelar
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        <x-icon name="verificar" class="icono-svg" style="width:18px;height:18px;" />
                        Actualizar paciente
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
        const currentProv = "{{ old('provincia', $paciente->provincia) }}";
        const currentDist = "{{ old('distrito', $paciente->distrito) }}";

        function fillDistricts(prov, selected) {
            selDist.innerHTML = '';
            if (!prov) {
                selDist.disabled = true;
                selDist.innerHTML = '<option value="">Primero elige provincia...</option>';
                return;
            }
            selDist.disabled = false;
            const opts = distritos[prov] || [];
            selDist.innerHTML = '<option value="">Selecciona distrito...</option>';
            opts.forEach(d => {
                const o = document.createElement('option');
                o.value = d;
                o.textContent = d;
                if (selected && selected === d) o.selected = true;
                selDist.appendChild(o);
            });
        }

        if (currentProv) {
            fillDistricts(currentProv, currentDist);
        }
        selProv.addEventListener('change', () => fillDistricts(selProv.value, null));
    </script>
@endsection
