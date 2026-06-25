<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Paciente;
use App\Models\Cita;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;

class CitaFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'recepcionista', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'odontologo', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('recepcionista');
        $this->actingAs($user);
    }

    #[Test]
    public function registrar_cita_valida()
    {
        $paciente = Paciente::factory()->create();
        $odontologo = User::factory()->create();
        $odontologo->assignRole('odontologo');

        // Crear una disponibilidad válida para el odontólogo
        \App\Models\OdontologoDisponibilidad::factory()->create([
            'odontologo_id' => $odontologo->id,
            'dia_semana' => now()->dayOfWeek ?: 7,
            'hora_inicio' => '08:00',
            'hora_fin' => '18:00',
        ]);

        $response = $this->post('/citas', [
            'paciente_id' => $paciente->id,
            'odontologo_id' => $odontologo->id,
            'fecha' => Carbon::today()->toDateString(),
            'hora_inicio' => '09:00',
            'hora_fin' => '10:00',
            'motivo' => 'Control dental',
        ]);

        $response->assertRedirect('/citas');
        $this->assertDatabaseHas('citas', ['motivo' => 'Control dental']);
    }

    #[Test]
    public function rechaza_cita_fuera_de_horario()
    {
        $paciente = Paciente::factory()->create();
        $odontologo = User::factory()->create();
        $odontologo->assignRole('odontologo');

        $response = $this->post('/citas', [
            'paciente_id' => $paciente->id,
            'odontologo_id' => $odontologo->id,
            'fecha' => Carbon::today()->toDateString(),
            'hora_inicio' => '23:00',
            'hora_fin' => '23:30',
        ]);

        $response->assertSessionHasErrors(['odontologo_id']);
    }
}
