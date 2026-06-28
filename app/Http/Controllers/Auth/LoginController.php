<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(Request $request): View
    {
        $portal = $request->validate([
            'portal' => ['nullable', Rule::in(['student', 'teacher'])],
        ])['portal'] ?? null;

        return view('auth.login', ['portal' => $portal]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['nullable', 'string', 'max:255', 'required_without:username'],
            'username' => ['nullable', 'string', 'max:255', 'required_without:login'],
            'password' => ['required', 'string'],
        ]);

        $login = $data['login'] ?? $data['username'];

        $credentials = [
            'login' => $login,
            'password' => $data['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['login' => 'Неверный идентификатор или пароль.'])
                ->onlyInput('login', 'username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
