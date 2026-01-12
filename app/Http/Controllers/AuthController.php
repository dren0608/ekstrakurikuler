<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required','string'],
            'password' => ['required'],
        ]);

        // Allow login by username or legacy NIS value
        $user = User::where('username', $data['username'])->orWhere('nis', $data['username'])->first();

        if (! $user) {
            return back()->withErrors(['username' => 'Username atau password salah'])->onlyInput('username');
        }

        $password = $data['password'];

        // First try standard Hash check (bcrypt)
        try {
            if (Hash::check($password, $user->password)) {
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                // Rehash if needed
                if (Hash::needsRehash($user->password)) {
                    $user->password = Hash::make($password);
                    $user->save();
                }

                return redirect()->intended(route('dashboard'));
            }
        } catch (\RuntimeException $e) {
            // Hash::check may throw if stored password is not bcrypt; fall through to plaintext fallback
        }

        // Fallback: if the stored password equals the provided password (plain text in DB)
        if ($user->password === $password) {
            // Re-hash and login
            $user->password = Hash::make($password);
            $user->save();

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['username' => 'Username atau password salah'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Admin-only registration
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'username' => ['nullable','string','max:50','unique:users,username','required_if:role,guru','required_if:role,guru_ekskul'],
            'nis' => ['nullable','string','max:50','unique:users,nis','required_if:role,murid'],
            'kelas' => ['nullable','string','max:100','required_if:role,murid'],
            'jurusan' => ['nullable','string','max:100','required_if:role,murid'],
            'email' => ['nullable','email','max:255','unique:users,email'],
            'password' => ['required','confirmed','min:6'],
            'role' => ['required','in:admin,murid,guru,guru_ekskul'],
        ]);

        // For murid, keep nis for backward compatibility but also set username
        $user = User::create([
            'name' => $data['name'],
            'nis' => $data['nis'] ?? null,
            'username' => $data['role'] === 'murid' ? ($data['nis'] ?? null) : ($data['username'] ?? null),
            'kelas' => $data['kelas'] ?? null,
            'jurusan' => $data['jurusan'] ?? null,
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()->route('dashboard')->with('status', 'User created');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
