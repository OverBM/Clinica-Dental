<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Pago;
use App\Models\Paciente;

class PagoFactory extends Factory
{
    protected $model = Pago::class;

    public function definition()
    {
        return [
            'paciente_id'      => Paciente::factory(),
            'documento_tipo'   => 'BOLETA',
            'documento_numero' => $this->faker->numerify('B###-#####'),
            'concepto'         => $this->faker->sentence(3),
            'monto'            => $this->faker->randomFloat(2, 10, 300),
            'moneda'           => 'PEN',
            'medio_pago'       => $this->faker->randomElement(['Efectivo', 'Tarjeta']),
            'fecha'            => now(),
        ];
    }
}
