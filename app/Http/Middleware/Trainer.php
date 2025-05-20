<?php
// Alex Hendrickx - r0892196

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Trainer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->type->id == 4) {
            return $next($request);
        }
        return abort(403, 'Enkel trainers hebben toegang tot deze pagina.');
    }
}
