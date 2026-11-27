<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || $user->status !== 'active') {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Vui lòng đăng nhập bằng tài khoản quản trị.');
        }

        $roleSlug = $user->role?->slug;
        if ($roleSlug !== 'admin') {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Chỉ tài khoản Quản trị viên mới có quyền truy cập.');
        }

        return $next($request);
    }
}
