<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $adminUsername = env('ADMIN_USERNAME');
        $adminPassword = env('ADMIN_PASSWORD');

        if ($request->username === $adminUsername && $request->password === $adminPassword) {
            session(['admin_logged_in' => true]);

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau kata laluan salah.');
    }

    public function logout()
    {
        session()->forget('admin_logged_in');

        return redirect('/admin/login');
    }
}
