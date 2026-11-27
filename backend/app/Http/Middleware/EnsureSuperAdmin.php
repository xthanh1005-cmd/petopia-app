<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::user()?->role?->slug !== 'admin') {
            abort(403, 'Chỉ Quản trị viên mới có quyền thực hiện chức năng này.');
        }

        return $next($request);
    }
}
