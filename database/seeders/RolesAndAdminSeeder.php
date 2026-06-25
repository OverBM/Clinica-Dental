<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\OdontologoDisponibilidad;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Crear roles base con guard_name = web
        foreach (['admin', 'recepcionista', 'odontologo', 'asistente', 'paciente'] as $r) {
            Role::firstOrCreate(['name' => $r, 'guard_name' => 'web']);
        }

        // 2) Crear/actualizar usuario administrador
        $admin = User::updateOrCreate(
            ['email' => 'admin@artedental.pe'],
            [
                'name'              => 'Administrador',
                'password'          => 'Admin#123',
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
            ]
        );
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // 3) Crear usuario odontólogo de ejemplo con disponibilidad
        $odontologo = User::updateOrCreate(
            ['email' => 'odontologo@artedental.pe'],
            [
                'name'              => 'Dr. Juan Pérez',
                'password'          => 'Odonto#123',
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
            ]
        );
        if (! $odontologo->hasRole('odontologo')) {
            $odontologo->assignRole('odontologo');
        }

        // 4) Crear disponibilidad del odontólogo
        //    Lunes a Viernes: 08:00 - 18:00
        //    Sábado:          08:00 - 13:00
        //    Domingo:         no trabaja
        $bloques = [
            [1, '08:00:00', '18:00:00'],
            [2, '08:00:00', '18:00:00'],
            [3, '08:00:00', '18:00:00'],
            [4, '08:00:00', '18:00:00'],
            [5, '08:00:00', '18:00:00'],
            [6, '08:00:00', '13:00:00'],
        ];

        foreach ($bloques as [$dia, $inicio, $fin]) {
            OdontologoDisponibilidad::updateOrCreate(
                [
                    'odontologo_id' => $odontologo->id,
                    'dia_semana'    => $dia,
                    'hora_inicio'   => $inicio,
                    'hora_fin'      => $fin,
                ],
                []
            );
        }
    }
}
