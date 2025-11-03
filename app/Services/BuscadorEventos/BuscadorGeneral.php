<?php
namespace App\Services\BuscadorEventos;

use App\Models\Evento;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class BuscadorGeneral implements BuscadorInterface
{
    /**
     * Buscar eventos según criterios
     *
     * Criterios posibles:
     *  - q: string (título, descripción o categoría)
     *  - solo_mios: bool (buscar solo eventos del usuario)
     *  - fecha_desde: datetime|string (fecha mínima de evento)
     *  - fecha_hasta: datetime|string (fecha máxima de evento)
     */
    public function buscar(array $criterios = []): Collection
    {
        $searchTerm = $criterios['q'] ?? null;
        $categoria = !empty($criterios['categoria']) ? strtolower(trim($criterios['categoria'])) : null;
        $fechaDesde = $criterios['fecha_desde'] ?? null;
        $fechaHasta = $criterios['fecha_hasta'] ?? null;

        $query = Evento::with(['categorias', 'fechasHoras', 'imagen', 'comentarios', 'organizador']);

        // Filtrar por usuario si aplica
        if (!empty($criterios['solo_mios']) && Auth::check()) {
            $userId = Auth::id();
            $query->whereHas('organizador', fn($q) => $q->where('usuario_id', $userId));
        }

        // Filtrar por texto (titulo o descripcion)
        if ($searchTerm) {
            $term = strtolower($searchTerm);
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(titulo) LIKE ?', ["%{$term}%"])
                ->orWhereRaw('LOWER(descripcion) LIKE ?', ["%{$term}%"]);
            });
        }

        // Filtrar por categoria
        if ($categoria) {
            $query->whereHas('categorias', function ($q) use ($categoria) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ["%{$categoria}%"]);
            });
        }

        // Filtrar por fecha
        if ($fechaDesde || $fechaHasta) {
            $query->whereHas('fechasHoras', function ($q) use ($fechaDesde, $fechaHasta) {
                if ($fechaDesde) $q->where('fecha_hora', '>=', $fechaDesde);
                if ($fechaHasta) $q->where('fecha_hora', '<=', $fechaHasta);
            });
        }

        // Obtener resultados y mapearlos para la vista
        return $query->get()->map(function ($evento) {
            $fechasOrdenadas = $evento->fechasHoras->sortBy('fecha_hora');
            $fechaProxima = $fechasOrdenadas->first(fn($f) => $f->fecha_hora >= now());
            if (!$fechaProxima) $fechaProxima = $fechasOrdenadas->last();

            $estado = 'sin fecha';
            if ($fechaProxima) {
                if ($fechaProxima->fecha_hora > now()) $estado = 'futuro';
                elseif ($fechaProxima->fecha_hora->format('Y-m-d') === now()->format('Y-m-d')) $estado = 'presente';
                else $estado = 'pasado';
            }

            return [
                'id' => $evento->id,
                'titulo' => $evento->titulo,
                'descripcion' => $evento->descripcion,
                'categorias' => $evento->categorias->pluck('nombre')->implode(', '),
                'imagen_url' => $evento->imagen ? asset($evento->imagen->ruta) : asset('imagenes/no-image.jpg'),
                'fecha_proxima' => $fechaProxima ? $fechaProxima->fecha_hora->toDateTimeString() : null,
                'estado' => $estado,
                'total_comentarios' => $evento->comentarios->count(),
                'organizador' => $evento->organizador ? $evento->organizador->usuario_id ?? $evento->organizador->id : null,
            ];
        });
    }

}
