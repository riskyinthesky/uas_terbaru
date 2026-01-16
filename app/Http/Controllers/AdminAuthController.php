<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // FORM LOGIN ADMIN
    public function loginForm()
    {
        return view('admin.login');
    }

    // PROSES LOGIN ADMIN
 public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $admin = Admin::where('email', $request->email)->first();

    if (!$admin || !Hash::check($request->password, $admin->password)) {
        return back()->withErrors([
            'email' => 'Email atau password salah'
        ]);
    }

    Auth::guard('admin')->login($admin);

    // REDIRECT KE INDEX PRODUCT
    return redirect()->route('admin.products');
}


    // LOGOUT ADMIN
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login')
            ->with('success', 'Logout admin berhasil');
    }
}
