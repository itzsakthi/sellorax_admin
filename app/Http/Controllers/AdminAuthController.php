<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        $password = trim($request->password);

        // Required credentials: Phone 9876543210, Password 123456
        if (($phone === '9876543210' || $request->phone === '9876543210') && $password === '123456') {
            session([
                'admin_logged_in' => true,
                'admin_user' => [
                    'name' => 'Sellorax Administrator',
                    'phone' => '9876543210',
                    'email' => 'admin@sellorax.in',
                ]
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Administrator!');
        }

        return back()->with('error', 'Invalid Credentials. Use Phone: 9876543210 and Password: 123456')->withInput();
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        session()->flush();
        return redirect()->route('admin.login')->with('success', 'Signed out successfully.');
    }
}
