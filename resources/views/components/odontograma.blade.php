{{-- Odontograma interactivo con persistencia via localStorage. --}}
{{-- Cada paciente tiene su propio odontograma guardado en el navegador. --}}
{{-- Prop :pacienteId es requerido para identificar el storage. --}}

@props(['class' => '', 'pacienteId' => null])

@php
    // Helper: devuelve el path SVG de un diente según tipo y orientación
    // Cada diente es un <g> con corona (rect redondeado), cuello, y raíces (path)
    // tipos: incisivo (1 raiz), premolar (2 raices), molar (2 raices)
    function dientePaths($tipo, $cx, $cy, $ancho) {
        // cy = centro vertical del diente completo
        // alto corona: ~28, alto cuello: ~6, alto raices: ~30
        $corona_alto = 28;
        $cuello_alto = 6;
        $raiz_alto = 30;
        $total_alto = $corona_alto + $cuello_alto + $raiz_alto;

        $corona_x = $cx - $ancho / 2;
        $corona_y = $cy - $total_alto / 2;
        $cuello_x = $corona_x + 2;
        $cuello_y = $corona_y + $corona_alto;
        $cuello_w = $ancho - 4;
        $raiz_top_y = $cuello_y + $cuello_alto;
        $raiz_bottom_y = $raiz_top_y + $raiz_alto;

        // Corona: rect redondeado
        $corona = sprintf(
            '<rect x="%.1f" y="%.1f" width="%.1f" height="%d" rx="5" fill="currentColor" stroke="var(--color-diente-stroke, #43474f)" stroke-width="1.2" />',
            $corona_x, $corona_y, $ancho, $corona_alto
        );

        // Cuello: rect delgado
        $cuello = sprintf(
            '<rect x="%.1f" y="%.1f" width="%.1f" height="%d" fill="currentColor" stroke="var(--color-diente-stroke, #43474f)" stroke-width="1" />',
            $cuello_x, $cuello_y, $cuello_w, $cuello_alto
        );

        // Raíces: 1 o 2 paths
        if ($tipo === 'incisivo') {
            // 1 raíz central
            $raiz_w = $ancho * 0.45;
            $raiz_x = $cx - $raiz_w / 2;
            $raiz = sprintf(
                '<path d="M %.1f %.1f L %.1f %.1f L %.1f %.1f Q %.1f %.1f %.1f %.1f L %.1f %.1f Z" fill="currentColor" stroke="var(--color-diente-stroke, #43474f)" stroke-width="1.2" />',
                $raiz_x, $raiz_top_y,
                $raiz_x + $raiz_w, $raiz_top_y,
                $raiz_x + $raiz_w * 0.85, $raiz_bottom_y - 2,
                $raiz_x + $raiz_w / 2, $raiz_bottom_y,
                $raiz_x + $raiz_w * 0.15, $raiz_bottom_y - 2,
                $raiz_x, $raiz_top_y
            );
        } else {
            // 2 raíces (premolar y molar)
            $raiz_w = $ancho * 0.32;
            $gap = $ancho * 0.08;
            $raiz1_x = $cx - $raiz_w - $gap / 2;
            $raiz2_x = $cx + $gap / 2;
            $raiz1 = sprintf(
                '<path d="M %.1f %.1f L %.1f %.1f L %.1f %.1f Q %.1f %.1f %.1f %.1f L %.1f %.1f Z" fill="currentColor" stroke="var(--color-diente-stroke, #43474f)" stroke-width="1.2" />',
                $raiz1_x, $raiz_top_y,
                $raiz1_x + $raiz_w, $raiz_top_y,
                $raiz1_x + $raiz_w * 0.8, $raiz_bottom_y - 2,
                $raiz1_x + $raiz_w / 2, $raiz_bottom_y,
                $raiz1_x + $raiz_w * 0.2, $raiz_bottom_y - 2,
                $raiz1_x, $raiz_top_y
            );
            $raiz2 = sprintf(
                '<path d="M %.1f %.1f L %.1f %.1f L %.1f %.1f Q %.1f %.1f %.1f %.1f L %.1f %.1f Z" fill="currentColor" stroke="var(--color-diente-stroke, #43474f)" stroke-width="1.2" />',
                $raiz2_x, $raiz_top_y,
                $raiz2_x + $raiz_w, $raiz_top_y,
                $raiz2_x + $raiz_w * 0.8, $raiz_bottom_y - 2,
                $raiz2_x + $raiz_w / 2, $raiz_bottom_y,
                $raiz2_x + $raiz_w * 0.2, $raiz_bottom_y - 2,
                $raiz2_x, $raiz_top_y
            );
            $raiz = $raiz1 . $raiz2;
        }

        return $corona . $cuello . $raiz;
    }

    // Anchos por tipo
    $anchos = ['incisivo' => 30, 'premolar' => 34, 'molar' => 38];
    $y_centro_superior = 130; // centro vertical del maxilar
    $y_centro_inferior = 330; // centro vertical de la mandíbula
    $x_inicio_q1 = 60;
    $x_inicio_q2 = 480;
    $x_inicio_q3 = 480;
    $x_inicio_q4 = 60;
    $gap = 8;

    // Dientes FDI por cuadrante
    $dientes = [
        // Q1 (sup. derecho) - paciente a la izquierda, FDI 18..11
        'q1' => [
            ['num' => 18, 'tipo' => 'molar'],
            ['num' => 17, 'tipo' => 'molar'],
            ['num' => 16, 'tipo' => 'molar'],
            ['num' => 15, 'tipo' => 'premolar'],
            ['num' => 14, 'tipo' => 'premolar'],
            ['num' => 13, 'tipo' => 'incisivo'],
            ['num' => 12, 'tipo' => 'incisivo'],
            ['num' => 11, 'tipo' => 'incisivo'],
        ],
        // Q2 (sup. izquierdo) - 21..28
        'q2' => [
            ['num' => 21, 'tipo' => 'incisivo'],
            ['num' => 22, 'tipo' => 'incisivo'],
            ['num' => 23, 'tipo' => 'incisivo'],
            ['num' => 24, 'tipo' => 'premolar'],
            ['num' => 25, 'tipo' => 'premolar'],
            ['num' => 26, 'tipo' => 'molar'],
            ['num' => 27, 'tipo' => 'molar'],
            ['num' => 28, 'tipo' => 'molar'],
        ],
        // Q3 (inf. izquierdo) - 31..38
        'q3' => [
            ['num' => 31, 'tipo' => 'incisivo'],
            ['num' => 32, 'tipo' => 'incisivo'],
            ['num' => 33, 'tipo' => 'incisivo'],
            ['num' => 34, 'tipo' => 'premolar'],
            ['num' => 35, 'tipo' => 'premolar'],
            ['num' => 36, 'tipo' => 'molar'],
            ['num' => 37, 'tipo' => 'molar'],
            ['num' => 38, 'tipo' => 'molar'],
        ],
        // Q4 (inf. derecho) - 48..41
        'q4' => [
            ['num' => 48, 'tipo' => 'molar'],
            ['num' => 47, 'tipo' => 'molar'],
            ['num' => 46, 'tipo' => 'molar'],
            ['num' => 45, 'tipo' => 'premolar'],
            ['num' => 44, 'tipo' => 'premolar'],
            ['num' => 43, 'tipo' => 'incisivo'],
            ['num' => 42, 'tipo' => 'incisivo'],
            ['num' => 41, 'tipo' => 'incisivo'],
        ],
    ];
@endphp

<div class="odontograma-contenedor {{ $class }}" {{ $attributes }}>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 460" preserveAspectRatio="xMidYMid meet" class="odontograma-svg" role="img" aria-labelledby="odontograma-titulo">
        <title id="odontograma-titulo">Odontograma interactivo — 32 dientes sistema FDI</title>

        {{-- Líneas divisorias de cuadrantes --}}
        <line x1="450" y1="40" x2="450" y2="420" stroke="#737780" stroke-width="1" stroke-dasharray="6 4" />
        <line x1="40" y1="230" x2="860" y2="230" stroke="#737780" stroke-width="1" stroke-dasharray="6 4" />

        {{-- Etiquetas de cuadrante --}}
        <text x="225" y="55" font-size="14" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">Sup. derecho (Q1)</text>
        <text x="675" y="55" font-size="14" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">Sup. izquierdo (Q2)</text>
        <text x="225" y="415" font-size="14" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">Inf. izquierdo (Q3)</text>
        <text x="675" y="415" font-size="14" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">Inf. derecho (Q4)</text>

        {{-- MAXILAR SUPERIOR (Q1) --}}
        @php $x = $x_inicio_q1; @endphp
        @foreach ($dientes['q1'] as $d)
            @php
                $ancho = $anchos[$d['tipo']];
                $cx = $x + $ancho / 2;
                $num = $d['num'];
            @endphp
            <g class="diente diente-fdi-{{ $num }}" data-fdi="{{ $num }}" data-tipo="{{ $d['tipo'] }}" tabindex="0" role="button" aria-label="Diente {{ $num }}">
                <title>Diente {{ $num }} ({{ $d['tipo'] }})</title>
                {!! dientePaths($d['tipo'], $cx, $y_centro_superior, $ancho) !!}
                <text x="{{ $cx }}" y="{{ $y_centro_superior + 60 }}" font-size="11" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">{{ $num }}</text>
            </g>
            @php $x += $ancho + $gap; @endphp
        @endforeach

        {{-- MAXILAR SUPERIOR (Q2) --}}
        @php $x = $x_inicio_q2; @endphp
        @foreach ($dientes['q2'] as $d)
            @php
                $ancho = $anchos[$d['tipo']];
                $cx = $x + $ancho / 2;
                $num = $d['num'];
            @endphp
            <g class="diente diente-fdi-{{ $num }}" data-fdi="{{ $num }}" data-tipo="{{ $d['tipo'] }}" tabindex="0" role="button" aria-label="Diente {{ $num }}">
                <title>Diente {{ $num }} ({{ $d['tipo'] }})</title>
                {!! dientePaths($d['tipo'], $cx, $y_centro_superior, $ancho) !!}
                <text x="{{ $cx }}" y="{{ $y_centro_superior + 60 }}" font-size="11" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">{{ $num }}</text>
            </g>
            @php $x += $ancho + $gap; @endphp
        @endforeach

        {{-- MANDÍBULA INFERIOR (Q3) --}}
        @php $x = $x_inicio_q3; @endphp
        @foreach ($dientes['q3'] as $d)
            @php
                $ancho = $anchos[$d['tipo']];
                $cx = $x + $ancho / 2;
                $num = $d['num'];
            @endphp
            <g class="diente diente-fdi-{{ $num }}" data-fdi="{{ $num }}" data-tipo="{{ $d['tipo'] }}" tabindex="0" role="button" aria-label="Diente {{ $num }}">
                <title>Diente {{ $num }} ({{ $d['tipo'] }})</title>
                {!! dientePaths($d['tipo'], $cx, $y_centro_inferior, $ancho) !!}
                <text x="{{ $cx }}" y="{{ $y_centro_inferior + 60 }}" font-size="11" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">{{ $num }}</text>
            </g>
            @php $x += $ancho + $gap; @endphp
        @endforeach

        {{-- MANDÍBULA INFERIOR (Q4) --}}
        @php $x = $x_inicio_q4; @endphp
        @foreach ($dientes['q4'] as $d)
            @php
                $ancho = $anchos[$d['tipo']];
                $cx = $x + $ancho / 2;
                $num = $d['num'];
            @endphp
            <g class="diente diente-fdi-{{ $num }}" data-fdi="{{ $num }}" data-tipo="{{ $d['tipo'] }}" tabindex="0" role="button" aria-label="Diente {{ $num }}">
                <title>Diente {{ $num }} ({{ $d['tipo'] }})</title>
                {!! dientePaths($d['tipo'], $cx, $y_centro_inferior, $ancho) !!}
                <text x="{{ $cx }}" y="{{ $y_centro_inferior + 60 }}" font-size="11" fill="#191c1e" text-anchor="middle" font-family="Inter, sans-serif" font-weight="600">{{ $num }}</text>
            </g>
            @php $x += $ancho + $gap; @endphp
        @endforeach
    </svg>
</div>

@once
    @push('scripts')
        <script>
            (function() {
                const STORAGE_PREFIX = 'odontograma_paciente_';
                let pacienteId = @json($pacienteId);

                if (!pacienteId) {
                    const el = document.querySelector('[data-paciente-id]');
                    if (el) {
                        pacienteId = el.dataset.pacienteId;
                    }
                }

                if (!pacienteId) {
                    pacienteId = 'default';
                }

                const storageKey = STORAGE_PREFIX + pacienteId;

                function cargarEstados() {
                    try {
                        const raw = localStorage.getItem(storageKey);
                        if (!raw) return [];
                        const parsed = JSON.parse(raw);
                        return Array.isArray(parsed) ? parsed : [];
                    } catch (e) {
                        return [];
                    }
                }

                function guardarEstados(estados) {
                    try {
                        localStorage.setItem(storageKey, JSON.stringify(estados));
                    } catch (e) {
                        console.warn('[Odontograma] No se pudo guardar en localStorage:', e);
                    }
                }

                function inicializarOdontograma() {
                    const estadosGuardados = cargarEstados();

                    document.querySelectorAll('.odontograma-svg .diente').forEach(function(diente) {
                        const fdi = diente.dataset.fdi;
                        if (estadosGuardados.includes(parseInt(fdi, 10)) || estadosGuardados.includes(fdi)) {
                            diente.classList.add('activo');
                        }

                        diente.addEventListener('click', function() {
                            diente.classList.toggle('activo');
                            const fdiNum = parseInt(diente.dataset.fdi, 10);
                            const activo = diente.classList.contains('activo');
                            let estados = cargarEstados();
                            if (activo) {
                                if (!estados.includes(fdiNum)) {
                                    estados.push(fdiNum);
                                }
                            } else {
                                estados = estados.filter(function(x) {
                                    return x !== fdiNum;
                                });
                            }
                            guardarEstados(estados);
                        });

                        diente.addEventListener('keydown', function(e) {
                            if (e.key === 'Enter' || e.key === ' ') {
                                e.preventDefault();
                                diente.click();
                            }
                        });
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', inicializarOdontograma);
                } else {
                    inicializarOdontograma();
                }
            })();
        </script>
    @endpush
@endonce
