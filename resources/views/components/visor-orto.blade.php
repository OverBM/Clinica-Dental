{{-- Visor ortodóncico de Maestro3D (basado en Three.js). --}}
{{-- Por defecto usa la URL demo de Maestro3D. El backend de Laravel --}}
{{-- pasará la URL tokenizada real por paciente vía la prop :src. --}}

@props([
    'src' => 'https://cloud.maestro3d.com/webViewer/webviewer_ortho.aspx?token_a=1&token_b=EE228751BB924D6DBE3ECF7A543B883D&token_c=EC1B57F79FE04DB08AC222FC9F5A2654&token_d=2806ABBAF6DB451AB159F27DB9CD8E74&token_time=490773673D33EC9A&token_to=webviewer_ortho.aspx&token_sign=c579b170b28983702061a50db734c4cdc0cfd8700f2de81ec685bb4df033f163401f201163a05b9bb7356bf5e42258632b23fe62a8faae820e4c03bda0a04878',
    'alt' => 'Escaneo intraoral',
    'class' => '',
])

<div class="envoltorio-visor-orto {{ $class }}" {{ $attributes }}>
    <div class="visor-orto-cabecera">
        <h3 class="visor-orto-titulo">Escaneo 3D</h3>
        <p class="visor-orto-subtitulo">{{ $alt }}</p>
    </div>

    <div class="visor-orto-marco">
        <iframe
            src="{{ $src }}"
            title="{{ $alt }}"
            class="visor-orto-iframe"
            allowfullscreen
        ></iframe>
    </div>
</div>
