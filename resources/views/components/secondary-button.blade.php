@props(['class' => '', 'type' => 'button'])

<button type="{{ $type }}" 
        class="px-6 py-3 rounded-full border border-primary text-primary font-bold hover:bg-primary hover:text-white transition-all active:scale-95 btn-micro {{ $class }}" 
        {{ $attributes }}>
    {{ $slot }}
</button>
