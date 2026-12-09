<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class TrmService
{
    /**
     * Consulta la TRM oficial de Colombia (datos.gov.co) y la cachea por 10 minutos.
     * Devuelve null si el servicio externo falla o no responde a tiempo.
     *
     * @return array{valor: float, vigencia: string}|null
     */
    public function obtenerActual(): ?array
    {
        $url = config('services.trm.url');

        if (empty($url)) {
            return null;
        }

        $cacheKey = 'trm_actual_' . md5($url);

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $respuesta = Http::timeout(10)->get($url, [
                '$limit' => 1,
                '$order' => 'vigenciadesde DESC',
            ]);

            if ($respuesta->failed()) {
                return null;
            }

            $datos = $respuesta->json();
            $registro = is_array($datos) ? ($datos[0] ?? null) : null;

            if (! is_array($registro) || ! isset($registro['valor'])) {
                return null;
            }

            $resultado = [
                'valor' => (float) $registro['valor'],
                'vigencia' => substr((string) ($registro['vigenciahasta'] ?? $registro['vigenciadesde'] ?? ''), 0, 10),
            ];

            Cache::put($cacheKey, $resultado, now()->addMinutes(10));

            return $resultado;
        } catch (Throwable) {
            return null;
        }
    }
}
