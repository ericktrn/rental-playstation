<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        $roles = Role::with('users')->get();
        return view('auth.login', compact('roles'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole($request->user());
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai. Periksa kembali atau gunakan tombol Quick Login Demo.']);
    }

    public function demoLogin(Request $request, string $roleSlug): RedirectResponse
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::where('role_id', $role->id)->first();

        if (! $user) {
            $user = User::create([
                'name' => 'Demo ' . $role->name,
                'email' => $roleSlug . '@rentalps.test',
                'phone' => '081200000000',
                'role_id' => $role->id,
                'password' => Hash::make('password'),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', 'Berhasil masuk sebagai ' . $user->name . ' (Role: ' . $role->name . ').');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'identity_number' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $pelangganRole = Role::firstOrCreate(
            ['slug' => 'pelanggan'],
            ['name' => 'Pelanggan', 'description' => 'Member / Penyewa PlayStation', 'is_system' => true]
        );

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'identity_number' => $validated['identity_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'role_id' => $pelangganRole->id,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal.index')
            ->with('success', 'Akun pelanggan berhasil dibuat. Silakan pilih unit PlayStation untuk dibooking.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.index')
            ->with('success', 'Anda telah keluar dari sesi.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        if ($user->hasRole('pelanggan')) {
            return redirect()->route('portal.index');
        }

        return redirect()->route('dashboard');
    }
}
