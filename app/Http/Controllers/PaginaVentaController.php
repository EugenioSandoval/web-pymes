<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PaginaVentaController extends Controller
{
    /**
     * Página de venta. Con /?rubro=veterinarias parte mostrando ese rubro,
     * útil para que cada anuncio lleve a su propia versión de la página.
     */
    public function __invoke(Request $request): View
    {
        $rubros = config('rubros');
        $pedido = $request->query('rubro');
        $elegido = is_string($pedido) && isset($rubros[$pedido]);

        return view('landing', [
            'negocio' => config('negocio'),
            'rubros' => $rubros,
            'activo' => $elegido ? $pedido : array_key_first($rubros),
            'elegido' => $elegido,
        ]);
    }
}
