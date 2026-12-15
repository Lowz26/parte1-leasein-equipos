<?php

namespace App\Services;

use App\Models\Equipo;
use Illuminate\Support\Facades\DB;

class EquipoValidationService
{
    /**
     * Valida una lista de códigos (exactos o subcadenas, case-insensitive) contra la tabla equipos.
     *
     * @param array<int, string|null> $codigosRaw
     * @return array{encontrados: array<int, string>, no_encontrados: array<int, string>}
     */
    public function validarCodigos(array $codigosRaw): array
    {
        $codigosLimpios = $this->normalizarCodigos($codigosRaw);
        $driver = DB::connection()->getDriverName();

        $encontrados = [];
        $noEncontrados = [];

        foreach ($codigosLimpios as $codigo) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $codigo);
            $pattern = '%' . $escaped . '%';

            $exists = $driver === 'pgsql'
                ? Equipo::whereRaw("codigo ILIKE ? ESCAPE '\\'", [$pattern])->exists()
                : Equipo::whereRaw("LOWER(codigo) LIKE LOWER(?) ESCAPE '\\'", [$pattern])->exists();

            if ($exists) {
                $encontrados[] = $codigo;
            } else {
                $noEncontrados[] = $codigo;
            }
        }

        return [
            'encontrados' => $encontrados,
            'no_encontrados' => $noEncontrados,
        ];
    }

    /**
     * Limpia espacios, descarta vacíos y deduplica preservando el orden original.
     *
     * @param array<int, string|null> $codigosRaw
     * @return array<int, string>
     */
    private function normalizarCodigos(array $codigosRaw): array
    {
        $vistos = [];
        $resultado = [];

        foreach ($codigosRaw as $item) {
            $limpio = trim((string) $item);

            if ($limpio === '') {
                continue;
            }

            $clave = mb_strtolower($limpio, 'UTF-8');

            if (isset($vistos[$clave])) {
                continue;
            }

            $vistos[$clave] = true;
            $resultado[] = $limpio;
        }

        return $resultado;
    }
}
