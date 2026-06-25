@props(['src' => '', 'class' => '', 'alt' => 'Modelo 3D dental'])

<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.2.0/model-viewer.min.js" defer></script>

<model-viewer
    src="{{ $src }}"
    class="{{ $class }}"
    alt="{{ $alt }}"
    loading="lazy"
    camera-controls
    auto-rotate
    rotation-per-second="25deg"
    shadow-intensity="0.8"
    shadow-softness="0.7"
    exposure="0.8"
    environment-image="neutral"
    style="width:100%; height:100%; min-height:200px; background:#e6e8ea; border-radius:0.75rem; --progress-bar-color: #00326b;"
    {{ $attributes }}
>
    <div slot="poster" style="display:flex; align-items:center; justify-content:center; width:100%; height:100%; min-height:200px; background:#f2f4f6; border-radius:0.75rem; color:#737780; flex-direction:column; gap:0.5rem;">
        <svg class="icono-svg" style="width:2.5rem;height:2.5rem;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 5.5C9 3 4 4 4 9c0 5 3 9 8 11 5-2 8-6 8-11 0-5-5-6-8-3.5z"/>
        </svg>
        <span style="font-size:0.8rem;">{{ $alt }}</span>
        @if(!$src)
            <span style="font-size:0.65rem; color:#9ca3af;">Descargue un modelo .glb en <code>public/models/</code></span>
        @endif
    </div>
    <div class="hidden" slot="progress-bar" style="display:none;"></div>
</model-viewer>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('model-viewer').forEach(mv => {
                mv.addEventListener('error', () => {
                    const fallback = document.createElement('div');
                    fallback.style.cssText = 'display:flex;align-items:center;justify-content:center;width:100%;height:200px;background:#e6e8ea;border-radius:0.75rem;color:#737780;flex-direction:column;gap:0.5rem;';
                    fallback.innerHTML = '<svg class="icono-svg" style="width:2.5rem;height:2.5rem;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 5.5C9 3 4 4 4 9c0 5 3 9 8 11 5-2 8-6 8-11 0-5-5-6-8-3.5z"/></svg><span style="font-size:0.8rem;">Modelo 3D no disponible</span>';
                    mv.parentNode?.insertBefore(fallback, mv);
                    mv.remove();
                });
            });
        </script>
    @endpush
@endonce
