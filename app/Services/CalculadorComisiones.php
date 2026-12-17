<?php

declare(strict_types=1);

namespace App\Services;

final class CalculadorComisiones
{
    /** Cada vendedor recibe una fila, incluso si no vendió en el período. */
    public function calcular(array $vendedores, array $ventas, array $reglas): array
    {
        $filas = [];
        foreach ($vendedores as $vendedor) {
            $filas[$vendedor['id']] = $vendedor + ['total' => 0, 'ventas' => []];
        }

        foreach ($ventas as $venta) {
            $id = $venta['vendedor_id'];
            $filas[$id]['total'] += $venta['monto_centavos'];
            $filas[$id]['ventas'][] = $venta;
        }

        foreach ($filas as $id => $fila) {
            $regla = $this->buscarRegla($fila['total'], $reglas);
            $tasa = $regla['porcentaje'] ?? 0;
            $filas[$id]['regla'] = $regla;
            $filas[$id]['tasa'] = $tasa;
            // Redondeo comercial a un centavo, una sola vez por vendedor.
            $filas[$id]['comision'] = intdiv($fila['total'] * $tasa + 50, 100);
        }

        return [
            'filas'      => $filas,
            'monto'      => array_sum(array_column($filas, 'total')),
            'comision'   => array_sum(array_column($filas, 'comision')),
            'cantidad'   => count($ventas),
        ];
    }

    /** Se elige el mínimo más alto alcanzado, independientemente del porcentaje. */
    public function buscarRegla(int $total, array $reglas): ?array
    {
        $elegida = null;
        foreach ($reglas as $regla) {
            $minimo = $regla['minimo_centavos'];
            if ($total >= $minimo && ($elegida === null || $minimo > $elegida['minimo_centavos'])) {
                $elegida = $regla;
            }
        }
        return $elegida;
    }
}
