<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Paciente;
use App\Models\User;
use Spatie\Permission\Models\Role;
use PHPUnit\Framework\Attributes\Test;

class PacienteFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'recepcionista', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole('recepcionista');
        $this->actingAs($user);
    }

    #[Test]
    public function registrar_paciente_valido()
    {
        $response = $this->post('/pacientes', [
            'nombre' => 'Laura',
            'apellido' => 'Torres',
            'dni' => '87654321',
            'telefono' => '987654321',
            'email' => 'laura@example.com',
        ]);

        $response->assertRedirect('/pacientes');
        $this->assertDatabaseHas('pacientes', ['dni' => '87654321']);
    }

    #[Test]
    public function rechaza_registro_con_dni_duplicado()
    {
        Paciente::factory()->create(['dni' => '12345678']);

        $response = $this->post('/pacientes', [
            'nombre' => 'Carlos',
            'apellido' => 'Ramos',
            'dni' => '12345678',
        ]);

        $response->assertSessionHasErrors(['dni']);
    }

    #[Test]
    public function rechaza_registro_con_campo_obligatorio_faltante()
    {
        $response = $this->post('/pacientes', [
            'apellido' => 'Mendoza',
            'dni' => '55555555',
        ]);

        $response->assertSessionHasErrors(['nombre']);
    }
}
