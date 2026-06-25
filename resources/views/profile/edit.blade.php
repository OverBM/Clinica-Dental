@extends('layouts.app')
@section('titulo', 'Mi Perfil - Clinical Excellence')
@section('titulo_panel', 'Mi Perfil')

@section('contenido')

<div class="max-w-2xl mx-auto">

    {{-- Profile Header --}}
    <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm border border-outline-variant/10 mb-8">
        <div class="flex items-center gap-6">
            <div class="w-20 h-20 rounded-full bg-primary-container flex items-center justify-center text-white text-3xl font-bold">
                {{ substr(Auth::user()->name, 0, 2) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold text-primary">{{ Auth::user()->name }}</h2>
                <p class="text-on-surface-variant">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    {{-- Update Profile Info --}}
    <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm border border-outline-variant/10 mb-8">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-primary-container flex items-center justify-center">
                <x-icon name="person" class="text-white"></x-icon>
            </div>
            <div>
                <h3 class="text-xl font-bold text-primary">Información del perfil</h3>
                <p class="text-on-surface-variant text-sm">Actualice su nombre y correo electrónico</p>
            </div>
        </div>

        @include('profile.partials.update-profile-information-form')
    </div>

    {{-- Update Password --}}
    <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm border border-outline-variant/10 mb-8">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-primary-container flex items-center justify-center">
                <x-icon name="lock" class="text-white"></x-icon>
            </div>
            <div>
                <h3 class="text-xl font-bold text-primary">Contraseña</h3>
                <p class="text-on-surface-variant text-sm">Cambie su contraseña actual</p>
            </div>
        </div>

        @include('profile.partials.update-password-form')
    </div>

    {{-- Delete Account --}}
    <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm border border-outline-variant/10 mb-8">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-error-container/30 flex items-center justify-center">
                <x-icon name="delete_forever" class="text-error"></x-icon>
            </div>
            <div>
                <h3 class="text-xl font-bold text-error">Eliminar cuenta</h3>
                <p class="text-on-surface-variant text-sm">Esta acción no se puede deshacer</p>
            </div>
        </div>

        @include('profile.partials.delete-user-form')
    </div>

</div>

@endsection
