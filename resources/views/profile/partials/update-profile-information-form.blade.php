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
        <h2 style="margin:0;font-weight:800;color:var(--ds-heading);font-size:1.2rem;">Informacion del perfil</h2>
        <p style="margin:4px 0 0;color:var(--ds-muted);font-size:.9rem;">Actualiza la informacion de tu cuenta y direccion de correo electronico.</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" style="margin-top:16px;">
        @csrf
        @method('patch')

        <div style="margin-bottom:14px;">
            <label for="name">Nombre</label>
            <input id="name" name="name" type="text" class="input-ghost" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="error-txt">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:14px;">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" class="input-ghost" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="error-txt">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div style="margin-top:8px;padding:10px;border-radius:8px;background:rgba(0,50,107,0.04);border:1px solid rgba(0,50,107,0.1);">
                    <p style="margin:0 0 6px;color:var(--ds-body);font-size:.9rem;">Tu direccion de correo no esta verificada.</p>
                    <button form="send-verification" style="background:none;border:none;color:var(--ds-accent);text-decoration:underline;cursor:pointer;padding:0;font-size:.9rem;">Haz clic aqui para reenviar el correo de verificacion.</button>
                    @if (session('status') === 'verification-link-sent')
                        <p style="margin:6px 0 0;font-weight:600;color:#166534;font-size:.85rem;">Se ha enviado un nuevo enlace de verificacion a tu correo.</p>
                    @endif
                </div>
            @endif
        </div>

        <div style="display:flex;align-items:center;gap:12px;">
            <x-primary-button>Guardar</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p style="margin:0;color:#166534;font-size:.9rem;" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)">Guardado.</p>
            @endif
        </div>
    </form>
</section>
