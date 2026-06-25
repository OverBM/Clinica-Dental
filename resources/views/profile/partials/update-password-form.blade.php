<style>
:root {
    --ds-heading: #191c1e;
    --ds-body: #43474f;
    --ds-muted: #737780;
    --ds-accent: #00326b;
    --ds-input: #e6e8ea;
}
.input-ghost {
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid var(--ds-input);
    background: var(--ds-input);
    color: var(--ds-heading);
    outline: none;
    transition: .2s;
}
.input-ghost:focus {
    border-color: var(--ds-accent);
    box-shadow: 0 0 0 2px rgba(0, 50, 107, 0.2);
}
label {
    display: block;
    margin-bottom: 4px;
    color: var(--ds-heading);
    font-weight: 700;
    font-size: .92rem;
}
.error-txt {
    color: #dc2626;
    font-size: .86rem;
    margin-top: 4px;
}
</style>

<section>
    <div style="margin-bottom:16px;">
        <h2 style="margin:0;font-weight:800;color:var(--ds-heading);font-size:1.2rem;">Actualizar contrasena</h2>
        <p style="margin:4px 0 0;color:var(--ds-muted);font-size:.9rem;">Asegurate de que tu cuenta use una contrasena larga y aleatoria para mantenerse segura.</p>
    </div>

    <form method="post" action="{{ route('password.update') }}" style="margin-top:16px;">
        @csrf
        @method('put')

        <div style="margin-bottom:14px;">
            <label for="update_password_current_password">Contrasena actual</label>
            <input id="update_password_current_password" name="current_password" type="password" class="input-ghost" autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="error-txt">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:14px;">
            <label for="update_password_password">Nueva contrasena</label>
            <input id="update_password_password" name="password" type="password" class="input-ghost" autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="error-txt">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:14px;">
            <label for="update_password_password_confirmation">Confirmar contrasena</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="input-ghost" autocomplete="new-password">
            @error('password_confirmation', 'updatePassword')
                <div class="error-txt">{{ $message }}</div>
            @enderror
        </div>

        <div style="display:flex;align-items:center;gap:12px;">
            <x-primary-button>Guardar</x-primary-button>
            @if (session('status') === 'password-updated')
                <p style="margin:0;color:#166534;font-size:.9rem;" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)">Guardado.</p>
            @endif
        </div>
    </form>
</section>
