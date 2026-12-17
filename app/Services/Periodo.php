<?php

namespace App\Services;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class Periodo
{
    public const INICIO = '2025-06-02';
    public const FIN = '2025-06-26';

    public function __construct(public string $desde, public string $hasta)
    {
        foreach ([$desde, $hasta] as $fecha) {
            if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D", $fecha)) {
                throw new InvalidArgumentException("Ingresa dos fechas válidas.");
            }
            $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
            if (!$dia || $dia->format('Y-m-d') !== $fecha || $fecha < '0001-01-01') {
                throw new InvalidArgumentException('Ingresa dos fechas válidas.');
            }
        }
        if ($desde > $hasta) {
            throw new InvalidArgumentException('La fecha de inicio debe ser anterior o igual a la fecha final.');
        }
    }
}
