<?php
// Alex Hendrickx - r0892196

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProspectiveMember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->type->id >= 2) {
            return $next($request);
        }
        return abort(403, 'Enkel kandidaat-leden hebben toegang tot deze pagina.');    }
}
