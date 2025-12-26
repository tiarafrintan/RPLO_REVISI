<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Admin;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('username', $data['username'])->first();
        if (!$admin) {
            return back()->withErrors(['auth' => 'Username atau password salah'])->withInput();
        }

        $stored = (string) $admin->password;
        $isBcrypt = Str::startsWith($stored, '$2y$') || Str::startsWith($stored, '$2a$') || Str::startsWith($stored, '$2b$');

        $valid = $isBcrypt
            ? Hash::check($data['password'], $stored)
            : hash_equals($stored, $data['password']);

        if (!$valid) {
            return back()->withErrors(['auth' => 'Username atau password salah'])->withInput();
        }

        // If stored password was plain text, upgrade it to bcrypt
        if (!$isBcrypt) {
            $admin->password = $data['password']; // model mutator will hash
            $admin->save();
        }

        $request->session()->regenerate();
        $request->session()->put('admin_id', $admin->id);
        $request->session()->put('admin_username', $admin->username);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
