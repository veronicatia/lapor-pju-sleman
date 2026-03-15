<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek user login
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Cek role admin (sesuaikan dengan struktur database kamu)
        $user = Auth::user();
        
        // Jika pakai kolom 'role'
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        
        // Jika pakai kolom 'is_admin'
        // if (!$user->is_admin) {
        //     abort(403, 'Unauthorized access.');
        // }
        
        return $next($request);
    }
}