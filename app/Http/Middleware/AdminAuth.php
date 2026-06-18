<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('admin_logged_in') || !session('admin_supabase_access_token')) {
            return redirect('/admin/login');
        }

        return $next($request);
    }
}
