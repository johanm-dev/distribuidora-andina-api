<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ColombiaGeoService;
use Illuminate\Http\JsonResponse;

class GeoController extends Controller
{
    public function __construct(private readonly ColombiaGeoService $geoService) {}

    public function departamentos(): JsonResponse
    {
        $departamentos = $this->geoService->departamentos();

        if ($departamentos === null) {
            return response()->json([
                'mensaje' => 'No fue posible consultar los departamentos de Colombia en este momento.',
            ], 503);
        }

        return response()->json(['data' => $departamentos]);
    }

    public function ciudades(int $departmentId): JsonResponse
    {
        $ciudades = $this->geoService->ciudadesPorDepartamento($departmentId);

        if ($ciudades === null) {
            return response()->json([
                'mensaje' => 'No fue posible consultar las ciudades de este departamento en este momento.',
            ], 503);
        }

        return response()->json(['data' => $ciudades]);
    }
}
