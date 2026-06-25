<aside x-data="{ abierto: '{{ 
    Route::is('estrategicos*') ? 'estrategicos' : 
    (Route::is('pacientes*') || Route::is('citas*') || Route::is('operativos*') || Route::is('historias*') ? 'operativos' : 
    (Route::is('rrhh*') || Route::is('soporte*') ? 'soporte' : 'ninguno')) }}' }" 
    class="flex flex-col h-full py-10 px-6 h-screen w-72 fixed left-0 top-0 bg-surface-container-low z-50">
    
    {{-- Logo / Brand --}}
    <div class="mb-8 flex items-center gap-3">
        <img src="/images/logo.png" alt="Arte Dental" class="h-10 w-auto">
        <span class="text-lg font-display font-bold text-primary">Arte Dental</span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-1 overflow-y-auto">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all duration-300 ease-in-out
                  {{ Route::is('dashboard') ? 'text-primary font-bold bg-surface-container-high/50 border-r-4 border-primary' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
            <x-icon name="dashboard" class="{{ Route::is('dashboard') ? 'text-primary' : 'text-on-surface-variant' }}"></x-icon>
            <span class="font-body">Panel de Control</span>
        </a>

        {{-- Estrategicos --}}
        <div x-data="{ open: {{ Route::is('estrategicos*') ? 'true' : 'false' }} }">
            <button @click="open = !open" 
                    class="w-full flex items-center gap-4 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors">
                <x-icon name="strategy"></x-icon>
                <span class="font-body flex-1 text-left">Estratégicos</span>
                <x-icon name="expand_circle_down" class="text-sm transition-transform" x-bind:class="open ? 'rotate-180' : ''"></x-icon>
            </button>
            <div x-show="open" class="ml-4 space-y-1 mt-1">
                <a href="{{ route('estrategicos.planeamiento') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('estrategicos.planeamiento*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="account_tree" class="text-lg"></x-icon>
                    <span class="font-body">Planeamiento</span>
                </a>
                <a href="{{ route('estrategicos.calidad') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('estrategicos.calidad*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="verified" class="text-lg"></x-icon>
                    <span class="font-body">Calidad</span>
                </a>
                <a href="{{ route('estrategicos.innovacion') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('estrategicos.innovacion*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="lightbulb" class="text-lg"></x-icon>
                    <span class="font-body">Innovación</span>
                </a>
            </div>
        </div>

        {{-- Operativos --}}
        <div x-data="{ open: {{ Route::is('pacientes*') || Route::is('citas*') || Route::is('operativos*') || Route::is('historias*') ? 'true' : 'false' }} }">
            <button @click="open = !open" 
                    class="w-full flex items-center gap-4 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors">
                <x-icon name="medical_services"></x-icon>
                <span class="font-body flex-1 text-left">Operativos</span>
                <x-icon name="expand_circle_down" class="text-sm transition-transform" x-bind:class="open ? 'rotate-180' : ''"></x-icon>
            </button>
            <div x-show="open" class="ml-4 space-y-1 mt-1">
                <a href="{{ route('pacientes.index') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('pacientes*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="group" class="text-lg"></x-icon>
                    <span class="font-body">Pacientes</span>
                </a>
                <a href="{{ route('citas.index') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('citas*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="event" class="text-lg"></x-icon>
                    <span class="font-body">Citas</span>
                </a>
                <a href="{{ route('operativos.diagnostico') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('operativos.diagnostico*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="stethoscope" class="text-lg"></x-icon>
                    <span class="font-body">Diagnóstico</span>
                </a>
                <a href="{{ route('operativos.tratamiento') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('operativos.tratamiento*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="medication" class="text-lg"></x-icon>
                    <span class="font-body">Tratamiento</span>
                </a>
                <a href="{{ route('operativos.seguimiento') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('operativos.seguimiento*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="monitoring" class="text-lg"></x-icon>
                    <span class="font-body">Seguimiento</span>
                </a>
            </div>
        </div>

        {{-- Soporte --}}
        <div x-data="{ open: {{ Route::is('rrhh*') || Route::is('soporte*') ? 'true' : 'false' }} }">
            <button @click="open = !open" 
                    class="w-full flex items-center gap-4 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors">
                <x-icon name="support"></x-icon>
                <span class="font-body flex-1 text-left">Soporte</span>
                <x-icon name="expand_circle_down" class="text-sm transition-transform" x-bind:class="open ? 'rotate-180' : ''"></x-icon>
            </button>
            <div x-show="open" class="ml-4 space-y-1 mt-1">
                <a href="{{ route('rrhh.index') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('rrhh*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="badge" class="text-lg"></x-icon>
                    <span class="font-body">RRHH</span>
                </a>
                <a href="{{ route('soporte.finanzas.index') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('soporte.finanzas*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="payments" class="text-lg"></x-icon>
                    <span class="font-body">Finanzas</span>
                </a>
                <a href="{{ route('soporte.administracion.index') }}" 
                   class="flex items-center gap-4 px-4 py-2.5 rounded-lg text-sm transition-colors
                          {{ Route::is('soporte.administracion*') ? 'text-primary font-bold bg-surface-container-high/50' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high' }}">
                    <x-icon name="settings" class="text-lg"></x-icon>
                    <span class="font-body">Administración</span>
                </a>
            </div>
        </div>
    </nav>

    {{-- Bottom Section --}}
    <div class="mt-auto space-y-4">
        {{-- User Profile --}}
        <div class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-highest/30">
            <div class="w-10 h-10 rounded-full overflow-hidden bg-primary-container flex items-center justify-center text-white font-bold">
                {{ substr(Auth::user()->name, 0, 2) }}
            </div>
            <div>
                <p class="text-sm font-bold text-on-surface">{{ Auth::user()->name }}</p>
                <p class="text-xs text-on-surface-variant">{{ ucfirst(Auth::user()->roles->pluck('name')->first() ?? 'Sin rol') }}</p>
            </div>
        </div>

        {{-- Nueva Consulta --}}
        <a href="{{ route('citas.create') }}" 
           class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-full bg-gradient-to-br from-primary to-primary-container text-white font-bold hover:shadow-lg transition-all active:scale-95">
            <x-icon name="add" class="text-sm"></x-icon>
            <span>Nueva Consulta</span>
        </a>

        {{-- Cerrar Sesion --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center gap-4 px-4 py-3 rounded-lg text-error hover:bg-error-container/20 transition-colors">
                <x-icon name="logout"></x-icon>
                <span class="font-body">Cerrar Sesión</span>
            </button>
        </form>
    </div>
</aside>
