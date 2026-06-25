@props(['type' => 'default', 'class' => ''])

@php
$estilos = [
    'activo' => 'bg-tertiary-fixed/20 text-on-tertiary-fixed',
    'pendiente' => 'bg-surface-container-high text-on-surface-variant',
    'inactivo' => 'bg-error-container/20 text-on-error-container',
    'default' => 'bg-surface-variant text-on-surface-variant',
];
$estilo = $estilos[$type] ?? $estilos['default'];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $estilo }} {{ $class }}" {{ $attributes }}>
    {{ $slot }}
</span>
