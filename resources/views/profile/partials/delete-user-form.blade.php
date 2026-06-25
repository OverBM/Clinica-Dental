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
.btn-danger {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 10px;
    font-weight: 700;
    border: 1px solid rgba(220, 38, 38, 0.3);
    background: rgba(220, 38, 38, 0.1);
    color: #dc2626;
    cursor: pointer;
    transition: .2s;
    text-decoration: none;
}
.btn-danger:hover {
    background: #dc2626;
    color: #fff;
}
</style>

<section>
    <div style="margin-bottom:16px;">
        <h2 style="margin:0;font-weight:800;color:var(--ds-heading);font-size:1.2rem;">Eliminar cuenta</h2>
        <p style="margin:4px 0 0;color:var(--ds-muted);font-size:.9rem;">Una vez eliminada tu cuenta, todos sus recursos y datos se eliminaran permanentemente. Antes de eliminar tu cuenta, descarga cualquier informacion que desees conservar.</p>
    </div>

    <button class="btn-danger" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"><x-icon name="eliminar" style="width:18px;height:18px"></x-icon> Eliminar cuenta</button>

    <div x-data="{ show: $errors->userDeletion->isNotEmpty() }" x-show="show" x-cloak>
        <form method="post" action="{{ route('profile.destroy') }}" style="margin-top:16px;padding:20px;border-radius:14px;border:1px solid rgba(220,38,38,0.15);background:rgba(220,38,38,0.04);">
            @csrf
            @method('delete')

            <h3 style="margin:0 0 8px;font-weight:800;color:var(--ds-heading);">¿Seguro que deseas eliminar tu cuenta?</h3>
            <p style="margin:0 0 16px;color:var(--ds-body);font-size:.9rem;">Una vez eliminada tu cuenta, todos sus recursos y datos se eliminaran permanentemente. Ingresa tu contrasena para confirmar.</p>

            <div style="margin-bottom:14px;">
                <label for="password">Contrasena</label>
                <input id="password" name="password" type="password" class="input-ghost" placeholder="Contrasena">
                @error('password', 'userDeletion')
                    <div class="error-txt">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                <button class="btn-danger" type="submit"><x-icon name="eliminar" style="width:16px;height:16px"></x-icon> Eliminar cuenta</button>
            </div>
        </form>
    </div>
</section>
