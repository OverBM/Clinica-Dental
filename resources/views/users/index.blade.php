@extends('layouts.app')

@section('titulo', 'Usuarios')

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
    max-width: 1100px;
    margin: 26px auto 60px;
    padding: 0 14px;
}
.btn-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    border: 1px solid transparent;
    padding: 10px 14px;
    border-radius: 12px;
    font-weight: 800;
    text-decoration: none;
    color: var(--ds-body);
    background: rgba(0, 50, 107, 0.06);
    border-color: rgba(0, 50, 107, 0.15);
    transition: .2s;
}
.btn-link:hover { background: rgba(0, 50, 107, 0.12); transform: translateY(-2px); }
.btn-link.primary { background: var(--ds-accent); border-color: transparent; color: #fff; }
.btn-link.primary:hover { background: #00224d; }
.btn-link.warn { background: linear-gradient(180deg, #f59e0b, #b45309); color: #111; border-color: transparent; }
.btn-link.danger { background: linear-gradient(180deg, #ef4444, #b91c1c); color: #fff; border-color: transparent; }
.tabla-usuarios {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 14px;
    color: var(--ds-body);
}
.tabla-usuarios thead { background: var(--ds-accent); }
.tabla-usuarios th, .tabla-usuarios td { padding: 12px 14px; text-align: left; }
.tabla-usuarios th { font-size: .82rem; color: #fff; text-transform: uppercase; letter-spacing: .02em; }
.tabla-usuarios tbody tr:nth-child(even) { background: rgba(0, 50, 107, 0.03); }
.tabla-usuarios tbody tr:hover { background: rgba(0, 50, 107, 0.08); }
.role-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: .8rem;
    font-weight: 700;
    background: var(--ds-input);
    border: 1px solid rgba(0, 50, 107, 0.15);
    color: var(--ds-heading);
}
.actions { display: flex; gap: 8px; flex-wrap: wrap; }
</style>

<div class="bg"></div>

<div class="wrap">
    <x-glass-card class="p-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <div style="color:var(--ds-muted);font-size:.9rem;">Administracion</div>
            <h1 style="margin:0; font-weight:900; color:var(--ds-heading); font-size:clamp(22px, 3.2vw, 32px);"><x-icon name="usuario" style="width:28px;height:28px;vertical-align:middle;margin-right:8px"></x-icon> Usuarios</h1>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <a href="{{ route('dashboard') }}" class="btn-link"><x-icon name="cerrar" style="width:16px;height:16px"></x-icon> Volver al Panel</a>
            <img src="/images/logo.png" alt="ArteDental" style="height:56px;">
        </div>
    </x-glass-card>

    <x-glass-card class="p-4">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <div style="color:var(--ds-muted);">Gestiona cuentas, correos y roles del personal.</div>
            <a href="{{ route('users.create') }}" class="btn-link primary"><x-icon name="mas" style="width:18px;height:18px"></x-icon> Nuevo usuario</a>
        </div>

        <div style="overflow-x:auto;border-radius:14px;">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th style="width:220px">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="font-weight:700;color:var(--ds-heading);">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @php
                                    $role = method_exists($u, 'getRoleNames')
                                        ? $u->getRoleNames()->first() ?? '&mdash;'
                                        : $u->role ?? '&mdash;';
                                @endphp
                                <span class="role-badge">{{ $role }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('users.edit', $u) }}" class="btn-link warn"><x-icon name="editar" style="width:16px;height:16px"></x-icon> Editar</a>
                                    <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('¿Eliminar usuario?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-link danger" type="submit"><x-icon name="eliminar" style="width:16px;height:16px"></x-icon> Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--ds-muted);padding:18px;">No hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-glass-card>
</div>
@endsection
