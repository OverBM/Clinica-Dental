@props(['icono' => '', 'titulo' => '', 'subtitulo' => '', 'contador' => '', 'class' => ''])

<div class="flex items-center justify-between mb-8 {{ $class }}">
    <div class="flex items-center gap-4">
        @if($icono)
            <div class="w-12 h-12 rounded-2xl bg-primary-container flex items-center justify-center">
                <x-icon name="{{ $icono }}" class="text-white" />
            </div>
        @endif
        <div>
            <h2 class="text-2xl font-bold text-primary">{{ $titulo }}</h2>
            @if($subtitulo)
                <p class="text-on-surface-variant text-sm">{{ $subtitulo }}</p>
            @endif
        </div>
    </div>
    @if($contador !== '')
        <div class="px-4 py-1.5 bg-surface-container-low rounded-full">
            <span class="text-sm font-bold text-on-surface-variant">{{ $contador }}</span>
        </div>
    @endif
    {{ $slot ?? '' }}
</div>
