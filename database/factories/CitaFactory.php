<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Paciente;
use App\Models\User;

class CitaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'paciente_id' => Paciente::factory(),
            'odontologo_id' => User::factory(),
            'fecha' => $this->faker->date(),
            'hora_inicio' => '10:00',
            'hora_fin' => '11:00',
            'estado' => 'programada',
            'motivo' => $this->faker->sentence(3),
        ];
    }
}
