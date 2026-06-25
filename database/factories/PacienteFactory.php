<?php

namespace Database\Factories;

use App\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\Factory;

class PacienteFactory extends Factory
{
    protected $model = Paciente::class;

    public function definition(): array
    {
        return [
            'nombre'           => $this->faker->firstName,
            'apellido'         => $this->faker->lastName,
            'dni'              => $this->faker->unique()->numerify('########'),
            'telefono'         => $this->faker->numerify('9########'),
            'email'            => $this->faker->unique()->safeEmail(),
            'fecha_nacimiento' => $this->faker->date(),
            'sexo'             => $this->faker->randomElement(['M', 'F', 'O']),
            'provincia'        => $this->faker->city,
            'distrito'         => $this->faker->citySuffix,
            'calle'            => 'Av. ' . $this->faker->streetName,
            'numero'           => $this->faker->buildingNumber,
            'direccion'        => null,
        ];
    }
}
