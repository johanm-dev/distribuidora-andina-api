<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class ColombiaGeoService
{
    /**
     * Obtiene la lista de departamentos de Colombia desde API Colombia (cacheada 24h).
     *
     * @return list<array{id: int, nombre: string}>|null
     */
    public function departamentos(): ?array
    {
        $baseUrl = rtrim((string) config('services.colombia.url'), '/');

        if ($baseUrl === '') {
            return null;
        }

        $cacheKey = 'colombia_departamentos_' . md5($baseUrl);

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $respuesta = Http::timeout(10)->get("{$baseUrl}/Department");

            if ($respuesta->failed()) {
                return null;
            }

            $datos = $respuesta->json();
            if (! is_array($datos) || empty($datos)) {
                return null;
            }

            $departamentos = collect($datos)
                ->filter(fn ($d) => is_array($d) && isset($d['id'], $d['name']))
                ->map(fn ($d) => [
                    'id' => (int) $d['id'],
                    'nombre' => (string) $d['name'],
                ])
                ->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();

            if (empty($departamentos)) {
                return null;
            }

            Cache::put($cacheKey, $departamentos, now()->addHours(24));

            return $departamentos;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Obtiene las ciudades de un departamento dado desde API Colombia (cacheadas 24h).
     *
     * @return list<array{id: int, nombre: string}>|null
     */
    public function ciudadesPorDepartamento(int $departmentId): ?array
    {
        $baseUrl = rtrim((string) config('services.colombia.url'), '/');

        if ($baseUrl === '' || $departmentId <= 0) {
            return null;
        }

        $cacheKey = "colombia_ciudades_{$departmentId}_" . md5($baseUrl);

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $respuesta = Http::timeout(10)->get("{$baseUrl}/Department/{$departmentId}/cities");

            if ($respuesta->failed()) {
                return null;
            }

            $datos = $respuesta->json();
            if (! is_array($datos)) {
                return null;
            }

            $ciudades = collect($datos)
                ->filter(fn ($c) => is_array($c) && isset($c['id'], $c['name']))
                ->map(fn ($c) => [
                    'id' => (int) $c['id'],
                    'nombre' => (string) $c['name'],
                ])
                ->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();

            if (! empty($ciudades)) {
                Cache::put($cacheKey, $ciudades, now()->addHours(24));
            }

            return $ciudades;
        } catch (Throwable) {
            return null;
        }
    }
}
