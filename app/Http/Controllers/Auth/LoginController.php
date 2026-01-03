<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('nik'));
        }

        $user = User::where('nik', $request->nik)->first();

        if (!$user) {
            return back()
                ->withErrors(['nik' => 'NIK tidak ditemukan.'])
                ->withInput($request->only('nik'));
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['password' => 'Password salah.'])
                ->withInput($request->only('nik'));
        }

        // setelah Hash::check lolos
        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();

        return match ($user->role) {
            'admin'        => redirect()->route('admin.dashboard'),
            'staff'        => redirect()->route('staff.dashboard'),
            'kepala_desa'  => redirect()->route('kepala-desa.dashboard'),
            'warga'        => redirect()->route('warga.dashboard'),
            default        => abort(403, 'Role tidak valid'),
        };


        // ⬅️ INI KUNCI POLA LAMA
        return $this->authenticated($request, $user);
    }

    /**
     * LOGIN CONTROLLER LAMA (ROLE-BASED REDIRECT)
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        if ($user->role === 'kepala_desa') {
            return redirect()->route('kepala-desa.dashboard');
        }

        return redirect()->route('warga.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
