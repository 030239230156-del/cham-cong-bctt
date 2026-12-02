<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Vui lòng nhập email hoặc số điện thoại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        // Đăng nhập bằng email hoặc số điện thoại
        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (Auth::attempt([$field => $data['login'], 'password' => $data['password'], 'is_active' => true], $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->must_change_password) {
                return redirect($user->role === 'admin' ? route('admin.edit', $user) : route('profile'))
                    ->with('status', 'Bạn đang dùng mật khẩu mặc định, hãy đổi mật khẩu mới.');
            }

            return redirect()->intended($user->role === 'admin' ? '/admin/tai-khoan' : '/cham-cong');
        }

        return back()
            ->withErrors(['login' => 'Thông tin đăng nhập không đúng.'])
            ->onlyInput('login');
    }
}