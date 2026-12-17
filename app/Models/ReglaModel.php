<?php

namespace App\Models;

use CodeIgniter\Model;

final class ReglaModel extends Model
{
    protected $table = 'reglas';

    public function porMinimo(): array
    {
        return $this->orderBy('minimo_centavos', 'DESC')->findAll();
    }
}
