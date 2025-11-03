<?php
namespace App\Facades;

use App\Services\BuscadorEventos\BuscadorFactory;

class EventoFacade {
    public static function buscar(string $tipo, array $criterios = []) {
        $buscador = BuscadorFactory::crear($tipo);
        return $buscador->buscar($criterios);
    }
}
