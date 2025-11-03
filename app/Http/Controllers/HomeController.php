<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use App\Facades\EventoFacade;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 9;
        $page = $request->get('page', 1);

        $eventos = EventoFacade::buscar('general', ['solo_mios' => false]);

        $items = $eventos instanceof Collection ? $eventos : Collection::make($eventos);

        $eventosPaginados = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('home', ['eventos' => $eventosPaginados]);
    }

    public function buscar(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:255',
            'page' => 'sometimes|integer|min:1'
        ]);

        $perPage = 9;
        $page = $request->input('page', 1);
        $criterios = 
        [
            'q' => $request->input('q'),
            'solo_mios' => Auth::check(),
            'fecha_desde' => $request->input('fecha_desde'),
            'fecha_hasta' => $request->input('fecha_hasta'),
            'categoria' => $request->input('categoria'),
        ];

        $eventosResultados = EventoFacade::buscar('general', $criterios);

        $totalResultados = $eventosResultados->count();
        $eventosResultados = $eventosResultados->forPage($page, $perPage);

        return view('resultados', [
            'eventos' => $eventosResultados,
            'terminoBusqueda' => $request->input('q'),
            'paginaActual' => $page,
            'porPagina' => $perPage,
            'totalResultados' => $totalResultados,
            'totalPaginas' => ceil($totalResultados / $perPage),
            'usuarioAutenticado' => Auth::check()
        ]);
    }
}
