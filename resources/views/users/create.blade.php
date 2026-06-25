@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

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
    max-width: 900px;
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
    margin: 6px 0 6px;
    color: var(--ds-heading);
    font-weight: 700;
    font-size: .92rem;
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
            <h1 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:clamp(22px, 3.2vw, 32px);"><x-icon name="usuario" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Nuevo usuario</h1>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <a href="{{ route('dashboard') }}" class="btn-link"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver al Panel</a>
            <img src="/images/logo.png" alt="ArteDental" style="height:56px;">
        </div>
    </x-glass-card>

    <form method="POST" action="{{ route('users.store') }}" autocomplete="off">
        @csrf
        <x-glass-card class="p-4">
            <div style="display:grid;grid-template-columns:1fr;gap:14px;max-width:600px;margin:auto;">
                <div>
                    <label for="name">Nombre</label>
                    <input id="name" name="name" class="input-ghost" value="{{ old('name') }}" placeholder="Nombre y apellido" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="input-ghost" value="{{ old('email') }}" placeholder="correo@dominio.com" required>
                </div>
                <div>
                    <label for="password">Contrasena</label>
                    <input id="password" type="password" name="password" class="input-ghost" placeholder="Minimo 8 caracteres" required>
                </div>
                <div>
                    <label for="role">Rol</label>
                    <select id="role" name="role" class="input-ghost" required>
                        <option value="">&mdash; Seleccionar &mdash;</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        <option value="recepcionista" @selected(old('role') === 'recepcionista')>Recepcionista</option>
                        <option value="odontologo" @selected(old('role') === 'odontologo')>Odontologo</option>
                        <option value="asistente" @selected(old('role') === 'asistente')>Asistente</option>
                    </select>
                </div>

                <div id="dispo-box" style="display:none; padding:16px; border-radius:12px; background:#f0f6ff; border:1.5px solid #b3d4fc;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                        <x-icon name="reloj" style="width:18px;height:18px;color:#00326b;"></x-icon>
                        <strong style="color:#00326b;">Disponibilidad del odont&oacute;logo</strong>
                    </div>
                    <div style="font-size:.85rem; color:#43474f; margin-bottom:10px;">Marca los d&iacute;as que trabaja y define su horario.</div>

                    <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
                        @php
                            $dias = [
                                1 => 'Lunes', 2 => 'Martes', 3 => 'Mi&eacute;rcoles',
                                4 => 'Jueves', 5 => 'Viernes', 6 => 'S&aacute;bado', 7 => 'Domingo',
                            ];
                        @endphp
                        @foreach ($dias as $num => $label)
                            <label class="dispo-dia-chip" data-dia="{{ $num }}" style="display:inline-flex; align-items:center; gap:6px; padding:8px 12px; border-radius:9999px; background:#fff; border:1.5px solid #d1d5db; cursor:pointer; font-weight:600; font-size:.85rem; user-select:none;">
                                <input type="checkbox" name="dias[]" value="{{ $num }}" style="margin:0; cursor:pointer;" {{ in_array($num, old('dias', [])) ? 'checked' : '' }}>
                                <span>{!! $label !!}</span>
                            </label>
                        @endforeach
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div>
                            <label for="hora_inicio" style="font-size:.85rem;">Hora inicio</label>
                            <input id="hora_inicio" type="time" name="hora_inicio" class="input-ghost" value="{{ old('hora_inicio', '08:00') }}">
                        </div>
                        <div>
                            <label for="hora_fin" style="font-size:.85rem;">Hora fin</label>
                            <input id="hora_fin" type="time" name="hora_fin" class="input-ghost" value="{{ old('hora_fin', '18:00') }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <x-secondary-button onclick="window.location.href='{{ route('users.index') }}'">Cancelar</x-secondary-button>
                <x-primary-button><x-icon name="verificar" style="width:18px;height:18px"></x-icon> Guardar</x-primary-button>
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
            dispoBox.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false);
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
