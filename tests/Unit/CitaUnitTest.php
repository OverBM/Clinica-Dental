<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Paciente;
use App\Models\Cita;
use App\Models\OdontologoDisponibilidad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;

class CitaUnitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();

        // Crear usuario autenticado con rol
        $user = User::factory()->create();
        if (method_exists($user, 'assignRole')) {
            // Crear rol si no existe y asignar
            \Spatie\Permission\Models\Role::findOrCreate('recepcionista', 'web');
            $user->assignRole('recepcionista');
        }
        $this->actingAs($user);
    }

    #[Test]
    public function puede_crear_una_cita_valida()
    {
        $paciente = Paciente::factory()->create();
        $odontologo = User::factory()->create();

        // Crear disponibilidad válida del odontólogo
        OdontologoDisponibilidad::create([
            'odontologo_id' => $odontologo->id,
            'dia_semana' => Carbon::parse('2025-10-15')->dayOfWeek ?: 7,
            'hora_inicio' => '08:00',
            'hora_fin' => '18:00',
        ]);

        $data = [
            'paciente_id'   => $paciente->id,
            'odontologo_id' => $odontologo->id,
            'fecha'         => '2025-10-15',
            'hora_inicio'   => '09:00',
            'hora_fin'      => '10:00',
            'motivo'        => 'Consulta general',
        ];

        $response = $this->post('/citas', $data);

        $response->assertRedirect(route('citas.index'));
        $this->assertDatabaseHas('citas', ['motivo' => 'Consulta general']);
    }

    #[Test]
    public function no_puede_crear_cita_sin_paciente_o_odontologo()
    {
        try {
            $this->post('/citas', [
                'fecha' => '2025-10-15',
                'hora_inicio' => '09:00',
                'hora_fin' => '10:00',
            ]);
            $this->fail('Se esperaba una ValidationException');
        } catch (ValidationException $e) {
            $this->assertTrue(true);
        }
    }

    #[Test]
    public function puede_actualizar_el_estado_de_la_cita()
    {
        $paciente = Paciente::factory()->create();
        $odontologo = User::factory()->create();

        $cita = Cita::factory()->create([
            'paciente_id' => $paciente->id,
            'odontologo_id' => $odontologo->id,
            'estado' => Cita::EST_PROGRAMADA,
        ]);

        $cita->update(['estado' => Cita::EST_ATENDIDA]);
        $this->assertEquals(Cita::EST_ATENDIDA, $cita->estado);
    }

    #[Test]
    public function puede_eliminar_una_cita()
    {
        $paciente = Paciente::factory()->create();
        $odontologo = User::factory()->create();

        $cita = Cita::factory()->create([
            'paciente_id' => $paciente->id,
            'odontologo_id' => $odontologo->id,
        ]);

        $cita->delete();

        $this->assertDatabaseMissing('citas', ['id' => $cita->id]);
    }

    #[Test]
    public function asigna_color_correcto_segun_estado()
    {
        $cita = new Cita(['estado' => Cita::EST_PROGRAMADA]);
        $this->assertEquals('bg-blue-600', $cita->badge_clase);

        $cita->estado = Cita::EST_ATENDIDA;
        $this->assertEquals('bg-emerald-600', $cita->badge_clase);

        $cita->estado = Cita::EST_CANCELADA;
        $this->assertEquals('bg-rose-600', $cita->badge_clase);
    }
}
