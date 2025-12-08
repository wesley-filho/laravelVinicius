<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfessorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        if (!in_array(Auth::user()->role, ['admin', 'professor'])) {
            abort(403, 'Acesso não autorizado para professores.');
        }
        
        return $next($request);
    }
}