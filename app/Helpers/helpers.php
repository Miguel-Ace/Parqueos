<?php

use Carbon\Carbon;

if (!function_exists('lugaresParqueoDisponible')) {
    // Saca la cantidad de lugares disponible de parqueos.
    
    function lugaresDisponibles($total,$texto)
    {
        return $total - count(array_filter(explode(',', $texto ?? '')));
    }
}

if (!function_exists('valoresUnicosArray')) {
    
    function valoresUnicosArray(array $a, array $b): array
    {
        return array_values(array_merge(
            array_diff($a, $b),
            array_diff($b, $a)
        ));
    }
}

if (!function_exists('nameMonth')) {
    
    function nameMonth(int $numberMonth): string
    {
        return Carbon::create()->month((int) $numberMonth)->locale('es')->monthName;;
    }
}
