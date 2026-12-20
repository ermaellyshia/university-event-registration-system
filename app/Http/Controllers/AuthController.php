<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    // FR1: Papar halaman login
    public function showLogin(): View|RedirectResponse
    {
        // Kalau dah login, terus ke dashboard ikut peranan
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    // FR1: Proses login
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'login_as' => ['nullable', 'in:student,admin'],
        ]);

        // Tamatkan sesi lama dulu, supaya cubaan login yang gagal
        // tidak "jatuh" ke dashboard pengguna sebelumnya.
        if (Auth::check()) {
            Auth::logout();
        }

        $credentials = $request->only('username', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Tab yang dipilih (Student/Admin) mesti sepadan dengan peranan akaun
            if ($request->filled('login_as') && Auth::user()->role !== $request->input('login_as')) {
                Auth::logout();
                $label = $request->input('login_as') === 'admin' ? 'an Admin' : 'a Student';

                return back()
                    ->withErrors(['username' => "This account is not {$label} account. Please choose the correct tab."])
                    ->onlyInput('username', 'login_as');
            }

            $request->session()->regenerate();   // elak session fixation
            return $this->redirectByRole();
        }

        return back()
            ->withErrors(['username' => 'Invalid username or password.'])
            ->onlyInput('username', 'login_as');
    }

    // FR1: Logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();       // padam sesi lama
        $request->session()->regenerateToken();  // token CSRF baru

        return redirect()->route('login')->with('status', 'You have been logged out.');
    }

    // Hantar pengguna ke dashboard yang betul
    private function redirectByRole(): RedirectResponse
    {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    }
}