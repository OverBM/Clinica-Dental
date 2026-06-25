<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Pago;
use App\Models\Paciente;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;

class PagoFeatureTest extends TestCase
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
    public function registrar_pago_valido()
    {
        $paciente = Paciente::factory()->create();

        $response = $this->post('/soporte/finanzas/pagos', [
            'paciente_id' => $paciente->id,
            'documento_tipo' => 'BOLETA',
            'concepto' => 'Consulta general',
            'monto' => 150.00,
            'moneda' => 'PEN',
            'medio_pago' => 'Efectivo',
            'fecha' => Carbon::today()->toDateString(),
        ]);

        $response->assertRedirect('/soporte/finanzas/pagos/registrados');
        $response->assertSessionHas('ok', '✅ Pago registrado correctamente.');
    }

    #[Test]
    public function rechaza_pago_con_campos_faltantes()
    {
        $response = $this->post('/soporte/finanzas/pagos', []);
        $response->assertSessionHasErrors(['paciente_id', 'concepto', 'monto']);
    }
}
