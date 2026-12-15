<?php

namespace Database\Seeders;

use App\Models\Equipo;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        $equipos = [
            ['codigo' => 'EQ001', 'tipo' => 'Laptop', 'cliente' => 'Banco Andino', 'estado' => 'Alquilado', 'fecha_entrega' => '2025-11-10'],
            ['codigo' => 'EQ002', 'tipo' => 'Laptop', 'cliente' => 'Clínica San Marcos', 'estado' => 'Alquilado', 'fecha_entrega' => '2025-11-14'],
            ['codigo' => 'EQ-A12', 'tipo' => 'Workstation', 'cliente' => 'TechNova Perú', 'estado' => 'Disponible', 'fecha_entrega' => '2025-12-01'],
            ['codigo' => 'EQ003', 'tipo' => 'Monitor', 'cliente' => 'Constructora Pacífico', 'estado' => 'Alquilado', 'fecha_entrega' => '2025-12-05'],
            ['codigo' => 'EQ004', 'tipo' => 'Laptop', 'cliente' => 'Retail Sur', 'estado' => 'En Mantenimiento', 'fecha_entrega' => '2025-12-12'],
            ['codigo' => 'EQ005', 'tipo' => 'Docking Station', 'cliente' => 'Grupo Pacífico Logística', 'estado' => 'Alquilado', 'fecha_entrega' => '2025-12-18'],
            ['codigo' => 'EQ006', 'tipo' => 'Tablet', 'cliente' => 'Financiera Sol', 'estado' => 'Disponible', 'fecha_entrega' => '2026-01-08'],
            ['codigo' => 'EQ007', 'tipo' => 'Laptop', 'cliente' => 'Estudio Legal Miranda', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-01-15'],
            ['codigo' => 'EQ008', 'tipo' => 'Monitor', 'cliente' => 'Minera Altiplano', 'estado' => 'En Tránsito', 'fecha_entrega' => '2026-01-22'],
            ['codigo' => 'EQ-B04', 'tipo' => 'Laptop', 'cliente' => 'Aseguradora Norte', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-02-03'],
            ['codigo' => 'EQ-B19', 'tipo' => 'Workstation', 'cliente' => 'TechNova Perú', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-02-11'],
            ['codigo' => 'EQ-C07', 'tipo' => 'Tablet', 'cliente' => 'Clínica San Marcos', 'estado' => 'Disponible', 'fecha_entrega' => '2026-02-19'],
            ['codigo' => 'LP-101', 'tipo' => 'Laptop', 'cliente' => 'Banco Andino', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-03-02'],
            ['codigo' => 'LP-102', 'tipo' => 'Laptop', 'cliente' => 'Financiera Sol', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-03-09'],
            ['codigo' => 'LP-103', 'tipo' => 'Laptop', 'cliente' => 'Retail Sur', 'estado' => 'Disponible', 'fecha_entrega' => '2026-03-14'],
            ['codigo' => 'LP-104', 'tipo' => 'Laptop', 'cliente' => 'Estudio Legal Miranda', 'estado' => 'En Mantenimiento', 'fecha_entrega' => '2026-03-21'],
            ['codigo' => 'LP-105', 'tipo' => 'Laptop', 'cliente' => 'Constructora Pacífico', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-04-04'],
            ['codigo' => 'LP-106', 'tipo' => 'Laptop', 'cliente' => 'Aseguradora Norte', 'estado' => 'En Tránsito', 'fecha_entrega' => '2026-04-12'],
            ['codigo' => 'MN-201', 'tipo' => 'Monitor', 'cliente' => 'Banco Andino', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-04-18'],
            ['codigo' => 'MN-202', 'tipo' => 'Monitor', 'cliente' => 'Grupo Pacífico Logística', 'estado' => 'Disponible', 'fecha_entrega' => '2026-04-25'],
            ['codigo' => 'MN-203', 'tipo' => 'Monitor', 'cliente' => 'Minera Altiplano', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-05-03'],
            ['codigo' => 'MN-204', 'tipo' => 'Docking Station', 'cliente' => 'TechNova Perú', 'estado' => 'Disponible', 'fecha_entrega' => '2026-05-11'],
            ['codigo' => 'WS-301', 'tipo' => 'Workstation', 'cliente' => 'Minera Altiplano', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-05-19'],
            ['codigo' => 'WS-302', 'tipo' => 'Workstation', 'cliente' => 'Constructora Pacífico', 'estado' => 'En Mantenimiento', 'fecha_entrega' => '2026-05-27'],
            ['codigo' => 'WS-303', 'tipo' => 'Workstation', 'cliente' => 'Grupo Pacífico Logística', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-06-05'],
        ];

        foreach ($equipos as $equipo) {
            Equipo::updateOrCreate(
                ['codigo' => $equipo['codigo']],
                [
                    'tipo' => $equipo['tipo'],
                    'cliente' => $equipo['cliente'],
                    'estado' => $equipo['estado'],
                    'fecha_entrega' => $equipo['fecha_entrega'],
                ]
            );
        }
    }
}
