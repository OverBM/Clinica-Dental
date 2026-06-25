@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
<style>
:root {
    --ds-heading: #191c1e;
    --ds-body: #43474f;
    --ds-muted: #737780;
    --ds-accent: #00326b;
    --ds-input: #e6e8ea;
}
.bg {
    position: fixed;
    inset: 0;
    z-index: -2;
    background:
        linear-gradient(180deg, rgba(6, 11, 28, .70), rgba(6, 11, 28, .55)),
        url('/images/bg-dashboard.jpg') center/cover no-repeat;
}
.wrap {
    max-width: 720px;
    margin: 26px auto 60px;
    padding: 0 14px;
}
.input-ghost {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid var(--ds-input);
    background: var(--ds-input);
    color: var(--ds-heading);
    outline: none;
    transition: .18s;
}
.input-ghost:focus {
    border-color: var(--ds-accent);
    box-shadow: 0 0 0 3px rgba(0, 50, 107, 0.2);
}
select.input-ghost option { background: #fff; color: var(--ds-heading); }
label {
    display: block;
    margin-top: 14px;
    margin-bottom: 4px;
    color: var(--ds-heading);
    font-weight: 700;
    font-size: .92rem;
}
.hint {
    color: var(--ds-muted);
    font-size: .8rem;
    margin-top: 4px;
}
.error-txt {
    color: #dc2626;
    font-size: .86rem;
    margin-top: 4px;
}
.form-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 20px;
}
</style>

<div class="bg"></div>

<div class="wrap">
    <x-glass-card class="p-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <div style="color:var(--ds-muted);font-size:.9rem;">Administracion / Usuarios</div>
            <h1 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:clamp(22px, 3.2vw, 32px);"><x-icon name="editar" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Editar usuario</h1>
        </div>
        <a href="{{ route('users.index') }}" class="btn-link"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver</a>
    </x-glass-card>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <x-glass-card class="p-4">
            <div style="max-width:600px;margin:auto;">
                <label for="name">Nombre</label>
                <input id="name" name="name" class="input-ghost" value="{{ old('name', $user->name) }}">
                @error('name')
                    <div class="error-txt">{{ $message }}</div>
                @enderror

                <label for="email">Email</label>
                <input id="email" type="email" name="email" class="input-ghost" value="{{ old('email', $user->email) }}">
                @error('email')
                    <div class="error-txt">{{ $message }}</div>
                @enderror

                <label for="password">Nueva contrasena (opcional)</label>
                <input id="password" type="password" name="password" class="input-ghost">
                <div class="hint">Dejalo en blanco para mantener la contrasena actual.</div>
                @error('password')
                    <div class="error-txt">{{ $message }}</div>
                @enderror

                <label for="role">Rol</label>
                @php $current = $user->getRoleNames()->first(); @endphp
                <select id="role" name="role" class="input-ghost">
                    @foreach ($roles as $r)
                        <option value="{{ $r }}" @selected(old('role', $current) === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
                @error('role')
                    <div class="error-txt">{{ $message }}</div>
                @enderror

                @php
                    $diasActuales = $disponibilidad->pluck('dia_semana')->toArray();
                    $horaIni = old('hora_inicio', $disponibilidad->first()?->hora_inicio ? substr($disponibilidad->first()->hora_inicio, 0, 5) : '08:00');
                    $horaFin = old('hora_fin', $disponibilidad->first()?->hora_fin ? substr($disponibilidad->first()->hora_fin, 0, 5) : '18:00');
                @endphp

                <div id="dispo-box" style="display:none; margin-top:18px; padding:16px; border-radius:12px; background:#f0f6ff; border:1.5px solid #b3d4fc;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                        <x-icon name="reloj" style="width:18px;height:18px;color:#00326b;"></x-icon>
                        <strong style="color:#00326b;">Disponibilidad del odont&oacute;logo</strong>
                    </div>
                    <div style="font-size:.85rem; color:#43474f; margin-bottom:10px;">
                        @if($disponibilidad->count() > 0)
                            Horario actual cargado. Modif&iacute;calo si es necesario.
                        @else
                            Este odont&oacute;logo a&uacute;n no tiene horario. Define sus d&iacute;as y horas.
                        @endif
                    </div>

                    <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
                        @php
                            $dias = [
                                1 => 'Lunes', 2 => 'Martes', 3 => 'Mi&eacute;rcoles',
                                4 => 'Jueves', 5 => 'Viernes', 6 => 'S&aacute;bado', 7 => 'Domingo',
                            ];
                        @endphp
                        @foreach ($dias as $num => $label)
                            <label class="dispo-dia-chip" data-dia="{{ $num }}" style="display:inline-flex; align-items:center; gap:6px; padding:8px 12px; border-radius:9999px; background:#fff; border:1.5px solid #d1d5db; cursor:pointer; font-weight:600; font-size:.85rem; user-select:none;">
                                <input type="checkbox" name="dias[]" value="{{ $num }}" style="margin:0; cursor:pointer;" {{ in_array($num, old('dias', $diasActuales)) ? 'checked' : '' }}>
                                <span>{!! $label !!}</span>
                            </label>
                        @endforeach
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div>
                            <label for="hora_inicio" style="font-size:.85rem; margin-top:0;">Hora inicio</label>
                            <input id="hora_inicio" type="time" name="hora_inicio" class="input-ghost" value="{{ $horaIni }}">
                        </div>
                        <div>
                            <label for="hora_fin" style="font-size:.85rem; margin-top:0;">Hora fin</label>
                            <input id="hora_fin" type="time" name="hora_fin" class="input-ghost" value="{{ $horaFin }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <x-secondary-button onclick="window.location.href='{{ route('users.index') }}'">Cancelar</x-secondary-button>
                <x-primary-button><x-icon name="verificar" style="width:18px;height:18px"></x-icon> Actualizar</x-primary-button>
            </div>
        </x-glass-card>
    </form>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const dispoBox   = document.getElementById('dispo-box');
    const diaChips   = document.querySelectorAll('.dispo-dia-chip');

    function toggleDispo() {
        if (roleSelect.value === 'odontologo') {
            dispoBox.style.display = 'block';
        } else {
            dispoBox.style.display = 'none';
        }
    }

    function updateChipStyle(chip) {
        const cb = chip.querySelector('input[type=checkbox]');
        if (cb.checked) {
            chip.style.background = '#00326b';
            chip.style.color = '#fff';
            chip.style.borderColor = '#00326b';
        } else {
            chip.style.background = '#fff';
            chip.style.color = '';
            chip.style.borderColor = '#d1d5db';
        }
    }

    roleSelect.addEventListener('change', toggleDispo);
    diaChips.forEach(chip => {
        updateChipStyle(chip);
        chip.addEventListener('click', (e) => {
            if (e.target.tagName !== 'INPUT') {
                const cb = chip.querySelector('input[type=checkbox]');
                cb.checked = !cb.checked;
            }
            setTimeout(() => updateChipStyle(chip), 0);
        });
    });
    toggleDispo();
</script>
@endsection
