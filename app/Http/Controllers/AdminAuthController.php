<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function loginView()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('exam.index');
        }

        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'يجب أن يكون حقل :attribute نصًا.',
            'max' => 'يجب ألا يزيد حقل :attribute عن :max حرفًا.',
        ], [
            'username' => 'اسم المستخدم',
            'password' => 'كلمة المرور',
        ]);

        $key = 'admin-login:' . hash('sha256', Str::lower($credentials['username']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'username' => 'عدد محاولات تسجيل الدخول كبير جدًا. يرجى المحاولة مرة أخرى بعد ' . RateLimiter::availableIn($key) . ' ثانية.',
            ]);
        }

        if (!Auth::guard('admin')->attempt($credentials)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        $intended = $request->session()->pull('url.intended');
        if (is_string($intended)) {
            $parts = parse_url($intended);
            $path = $parts['path'] ?? '';
            if (
                ($parts['host'] ?? $request->getHost()) === $request->getHost()
                && preg_match('#^/(exam|question)(/|$)#', $path)
            ) {
                return redirect()->to($intended);
            }
        }

        return redirect()->route('exam.index');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'تم تسجيل الخروج بنجاح.');
    }
}
