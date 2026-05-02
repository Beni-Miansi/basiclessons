<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        if (! auth()->user()->isAdmin()) {
            abort(403, 'Accès refusé. Vous n\'avez pas les droits administrateur.');
        }

        return $next($request);
    }
}
