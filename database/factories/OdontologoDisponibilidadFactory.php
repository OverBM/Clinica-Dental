<?php

namespace Database\Factories;

use App\Models\OdontologoDisponibilidad;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OdontologoDisponibilidadFactory extends Factory
{
    protected $model = OdontologoDisponibilidad::class;

    public function definition(): array
    {
        return [
            'odontologo_id' => User::factory(), // crea un odontólogo
            'dia_semana'    => $this->faker->numberBetween(1, 7), // lunes a domingo
            'hora_inicio'   => '08:00',
            'hora_fin'      => '17:00',
        ];
    }
}
