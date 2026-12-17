<?php

namespace App\Models;

use CodeIgniter\Model;

final class VendedorModel extends Model
{
    protected $table = 'vendedor';

    public function todos(): array
    {
        return $this->orderBy('id')->findAll();
    }
}
