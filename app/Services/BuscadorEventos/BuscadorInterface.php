<?php
namespace App\Services\BuscadorEventos;

use Illuminate\Support\Collection;

interface BuscadorInterface {
    public function buscar(array $criterios = []): Collection;
}