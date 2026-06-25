@props(['class' => '', 'placeholder' => '', 'type' => 'text', 'name' => ''])

<input type="{{ $type }}" name="{{ $name }}" placeholder="{{ $placeholder }}"
       class="w-full bg-surface-container-high/50 border-none rounded-full py-3.5 px-5 text-sm placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary transition-all {{ $class }}"
       {{ $attributes }}>
