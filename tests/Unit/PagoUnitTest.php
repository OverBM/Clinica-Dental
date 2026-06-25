<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Pago;
use App\Models\Paciente;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;

class PagoUnitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();

        // Crear roles necesarios
        Role::firstOrCreate(['name' => 'recepcionista', 'guard_name' => 'web']);

        // Crear usuario autenticado con rol
        $user = User::factory()->create();
        $user->assignRole('recepcionista');
        $this->actingAs($user);
    }

    #[Test]
    public function puede_registrar_un_pago_valido(): void
    {
        $paciente = Paciente::factory()->create();

        $data = [
            'paciente_id'      => $paciente->id,
            'documento_tipo'   => 'BOLETA',
            'documento_numero' => 'B001-000123',
            'concepto'         => 'Consulta general',
            'monto'            => 80.50,
            'moneda'           => 'PEN',
            'medio_pago'       => 'Efectivo',
            'numero_operacion' => null,
            'fecha'            => Carbon::now()->format('Y-m-d'),
            'observacion'      => 'Pago en recepción',
        ];

        $response = $this->post('/soporte/finanzas/pagos', $data);

        // Ajustamos a la ruta correcta (según tu redirección real)
        $response->assertRedirect('/soporte/finanzas/pagos/registrados');
        $this->assertDatabaseHas('pagos', ['concepto' => 'Consulta general']);
    }

    #[Test]
    public function no_puede_registrar_pago_con_campos_faltantes(): void
    {
        try {
            $this->post('/soporte/finanzas/pagos', [
                'paciente_id' => null,
                'concepto'    => null,
            ]);
            $this->fail('Se esperaba ValidationException, pero no se lanzó.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('paciente_id', $e->errors());
            $this->assertArrayHasKey('documento_tipo', $e->errors());
            $this->assertArrayHasKey('monto', $e->errors());
        }
    }

    #[Test]
    public function puede_listar_pagos_registrados(): void
    {
        $usuario  = Auth::user();
        $paciente = Paciente::factory()->create();

        Pago::factory()->create([
            'paciente_id'    => $paciente->id,
            'concepto'       => 'Radiografía dental',
            'monto'          => 120.00,
            'moneda'         => 'PEN',
            'medio_pago'     => 'Tarjeta',
            'fecha'          => Carbon::now(),
            'registrado_por' => $usuario->id, // ✅ agregado
        ]);

        $response = $this->get('/soporte/finanzas/pagos/registrados');
        $response->assertStatus(200);
    }

    #[Test]
    public function verifica_relacion_con_paciente_y_usuario(): void
    {
        $paciente = Paciente::factory()->create();
        $usuario  = Auth::user();

        $pago = Pago::create([
            'paciente_id'      => $paciente->id,
            'documento_tipo'   => 'FACTURA',
            'documento_numero' => 'F001-000999',
            'concepto'         => 'Limpieza dental',
            'monto'            => 60.00,
            'moneda'           => 'PEN',
            'medio_pago'       => 'Yape',
            'fecha'            => Carbon::now(),
            'registrado_por'   => $usuario->id,
        ]);

        $this->assertEquals($paciente->id, $pago->paciente->id);
        $this->assertEquals($usuario->id, $pago->usuario->id);
    }
}
