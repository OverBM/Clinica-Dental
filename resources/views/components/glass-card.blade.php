@props(['class' => ''])

<div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/10 {{ $class }}" {{ $attributes }}>
    {{ $slot }}
</div>
