<?php
namespace App\Services\BuscadorEventos;

class BuscadorFactory {
    public static function crear(string $tipo): BuscadorInterface {
        return match($tipo) {
            'general' => new BuscadorGeneral(),
            'categoria' => new BuscadorPorCategoria(),
            'fecha' => new BuscadorPorFecha(),
            default => throw new \Exception("Tipo de buscador no válido")
        };
    }
}
