<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (
            $user && $user->must_change_password
            && !$request->routeIs('profile', 'profile.update', 'profile.password', 'logout')
        ) {

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bạn cần đổi mật khẩu trước khi tiếp tục.'], 403);
            }
            return redirect()->route('profile');
        }

        return $next($request);
    }
}