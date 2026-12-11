<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictRoleTenToTarGas
{
    /**
     * Restrict role 10 to the gasoline card delivery module.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ((string) $request->session()->get('id_rol') === '10'
            && !$request->routeIs('mesaEntregaTarGas', 'entregaTarGas', 'datosemp', 'cerrar_sesion')) {
            return redirect()->route('mesaEntregaTarGas');
        }

        return $next($request);
    }
}
