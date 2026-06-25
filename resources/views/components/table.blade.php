@props(['class' => ''])

<div class="overflow-x-auto rounded-2xl {{ $class }}" {{ $attributes }}>
    <table class="w-full border-collapse">
        {{ $slot }}
    </table>
</div>
