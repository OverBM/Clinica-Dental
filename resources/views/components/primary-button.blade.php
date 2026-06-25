@props(['class' => '', 'type' => 'submit'])

<button type="{{ $type }}" 
        class="px-6 py-3 rounded-full bg-gradient-to-br from-primary to-primary-container text-white font-bold hover:shadow-lg transition-all active:scale-95 btn-micro {{ $class }}" 
        {{ $attributes }}>
    {{ $slot }}
</button>
