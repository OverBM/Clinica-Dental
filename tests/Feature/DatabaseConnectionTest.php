<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class DatabaseConnectionTest extends TestCase
{
    /** @test */
    public function verifica_conexion_a_base_de_datos()
    {
        $this->assertTrue(DB::connection()->getPdo() instanceof \PDO);
    }
}
