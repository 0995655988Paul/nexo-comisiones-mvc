<?php

namespace App\Models;

use CodeIgniter\Model;

final class VentaModel extends Model
{
    protected $table = 'ventas';

    public function enPeriodo(string $desde, string $hasta): array
    {
        // Las fechas ISO sin hora se comparan incluyendo los dos extremos.
        return $this->select('ventas.*, vendedor.nombre')
            ->join('vendedor', 'vendedor.id = ventas.vendedor_id')
            ->where('fecha >=', $desde)
            ->where('fecha <=', $hasta)
            ->orderBy('fecha')->orderBy('ventas.id')
            ->findAll();
    }

    public function limites(): array
    {
        return $this->selectMin('fecha', 'primera')
            ->selectMax('fecha', 'ultima')->first();
    }
}
