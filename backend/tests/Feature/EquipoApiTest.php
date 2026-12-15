<?php

namespace Tests\Feature;

use Database\Seeders\EquipoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_equipos_retorna_todos_los_registros_con_estructura_esperada(): void
    {
        $this->seed(EquipoSeeder::class);

        $response = $this->getJson('/api/equipos');

        $response->assertStatus(200)
            ->assertJsonCount(25)
            ->assertJsonStructure([
                '*' => ['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega'],
            ])
            ->assertJsonFragment([
                'codigo' => 'EQ001',
                'tipo' => 'Laptop',
                'cliente' => 'Banco Andino',
                'estado' => 'Alquilado',
                'fecha_entrega' => '2025-11-10',
            ])
            ->assertJsonFragment([
                'codigo' => 'EQ-A12',
            ]);
    }

    public function test_validar_equipos_encuentra_exactos_y_subcadenas_case_insensitive(): void
    {
        $this->seed(EquipoSeeder::class);

        $response = $this->postJson('/api/validar-equipos', [
            'codigos' => ['EQ001', 'eq-a', 'LP-10', 'EQ999'],
        ]);

        $response->assertStatus(200)
            ->assertExactJson([
                'encontrados' => ['EQ001', 'eq-a', 'LP-10'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_validar_equipos_limpia_espacios_vacios_y_duplicados(): void
    {
        $this->seed(EquipoSeeder::class);

        $response = $this->postJson('/api/validar-equipos', [
            'codigos' => ['  EQ001  ', '', '   ', 'eq001', 'EQ002', 'EQ999', ' eq999 '],
        ]);

        $response->assertStatus(200)
            ->assertExactJson([
                'encontrados' => ['EQ001', 'EQ002'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_validar_equipos_escapa_comodines_sql(): void
    {
        $this->seed(EquipoSeeder::class);

        $response = $this->postJson('/api/validar-equipos', [
            'codigos' => ['%', '_', 'EQ%'],
        ]);

        $response->assertStatus(200)
            ->assertExactJson([
                'encontrados' => [],
                'no_encontrados' => ['%', '_', 'EQ%'],
            ]);
    }

    public function test_validar_equipos_retorna_422_cuando_payload_es_invalido(): void
    {
        $this->postJson('/api/validar-equipos', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['codigos']);

        $this->postJson('/api/validar-equipos', ['codigos' => 'EQ001'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['codigos']);

        $this->postJson('/api/validar-equipos', ['codigos' => []])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['codigos']);
    }
}
