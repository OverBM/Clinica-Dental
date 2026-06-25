<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Paciente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Validation\ValidationException;

class PacienteUnitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
{
    parent::setUp();
    $this->withoutExceptionHandling();

    // Crear usuario autenticado con rol
    $user = \App\Models\User::factory()->create();

    // Asegurar que existe el rol requerido
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);

    // Asignar rol al usuario
    $user->assignRole('admin');

    // Autenticar usuario
    $this->actingAs($user);
}


    #[Test]
    public function puede_crear_un_paciente_con_datos_validos(): void
    {
        $data = [
            'nombre' => 'Laura',
            'apellido' => 'Torres',
            'dni' => '12345678',
            'telefono' => '987654321',
            'email' => 'laura@example.com',
            'calle' => 'Av. Ferrocarril',
            'numero' => '321',
        ];

        $response = $this->post('/pacientes', $data);

        $response->assertRedirect('/pacientes');
        $this->assertDatabaseHas('pacientes', ['dni' => '12345678']);
    }

    #[Test]
    public function no_puede_crear_paciente_con_dni_repetido(): void
    {
        Paciente::factory()->create([
            'dni' => '87654321',
        ]);

        try {
            $response = $this->post('/pacientes', [
                'nombre' => 'Maria',
                'apellido' => 'Lopez',
                'dni' => '87654321',
                'telefono' => '999888777',
            ]);

            // Si no lanza excepción, revisamos si al menos muestra error en sesión
            $response->assertSessionHasErrors(['dni']);
        } catch (ValidationException $e) {
            // Captura la excepción y confirma que el campo problemático es "dni"
            $this->assertArrayHasKey('dni', $e->errors());
        }
    }

    #[Test]
    public function puede_actualizar_datos_del_paciente(): void
    {
        $paciente = Paciente::create([
            'nombre' => 'Laura',
            'apellido' => 'Torres',
            'dni' => '11112222',
        ]);

        $response = $this->put("/pacientes/{$paciente->id}", [
            'nombre' => 'Laura Editada',
            'apellido' => 'Torres',
            'dni' => '11112222',
        ]);

        $response->assertRedirect('/pacientes');
        $this->assertDatabaseHas('pacientes', ['nombre' => 'Laura Editada']);
    }

    #[Test]
    public function puede_eliminar_un_paciente(): void
    {
        $paciente = Paciente::create([
            'nombre' => 'Pedro',
            'apellido' => 'Ramos',
            'dni' => '99998888',
        ]);

        $response = $this->delete("/pacientes/{$paciente->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('pacientes', ['dni' => '99998888']);
    }

    #[Test]
    public function construye_direccion_automaticamente_si_no_se_envia(): void
    {
        $data = [
            'nombre' => 'Julio',
            'apellido' => 'Pérez',
            'dni' => '44556677',
            'calle' => 'Av. San Carlos',
            'numero' => '456',
        ];

        $this->post('/pacientes', $data);

        $this->assertDatabaseHas('pacientes', [
            'direccion' => 'Av. San Carlos N° 456'
        ]);
    }

    #[Test]
    public function retorna_nombre_completo_correcto(): void
    {
        $paciente = Paciente::create([
            'nombre' => 'Marta',
            'apellido' => 'Vega',
            'dni' => '12312312',
        ]);

        $this->assertEquals('Marta Vega', $paciente->nombre_completo);
    }

    #[Test]
    public function genera_direccion_completa_correcta(): void
    {
        $paciente = Paciente::create([
            'nombre' => 'Luis',
            'apellido' => 'Huamán',
            'dni' => '98765432',
            'calle' => 'Av. Ferrocarril',
            'numero' => '321',
        ]);

        $this->assertEquals('Av. Ferrocarril N° 321', $paciente->direccion_completa);
    }

    #[Test]
    public function genera_ubicacion_correcta(): void
    {
        $paciente = Paciente::create([
            'nombre' => 'Lucía',
            'apellido' => 'Gómez',
            'dni' => '22334455',
            'distrito' => 'El Tambo',
            'provincia' => 'Huancayo',
        ]);

        $this->assertEquals('El Tambo, Huancayo', $paciente->ubicacion);
    }

    #[Test]
    public function retorna_null_si_no_tiene_ubicacion(): void
    {
        $paciente = Paciente::create([
            'nombre' => 'Paciente sin ubicación',
            'apellido' => 'N/A',
            'dni' => '77889900',
        ]);

        $this->assertNull($paciente->ubicacion);
    }
}
