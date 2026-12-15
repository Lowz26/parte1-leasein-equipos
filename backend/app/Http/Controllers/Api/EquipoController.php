<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ValidarEquiposRequest;
use App\Models\Equipo;
use App\Services\EquipoValidationService;
use Illuminate\Http\JsonResponse;

class EquipoController extends Controller
{
    public function index(): JsonResponse
    {
        $equipos = Equipo::orderBy('id')
            ->get(['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega']);

        return response()->json($equipos);
    }

    public function validar(ValidarEquiposRequest $request, EquipoValidationService $service): JsonResponse
    {
        $resultado = $service->validarCodigos($request->validated('codigos'));

        return response()->json($resultado);
    }
}
