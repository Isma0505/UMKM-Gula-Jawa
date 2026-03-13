<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user instanceof User && $user->hasFullAccess()) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Akses ditolak!');
    }
}
