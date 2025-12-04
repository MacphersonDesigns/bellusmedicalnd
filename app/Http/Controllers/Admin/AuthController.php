<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        try{
            $request->validate([
                'email'    => 'required|email',
                'password' => 'required|min:6',
            ]);

            if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
                $user = Auth::user();

                if ($user->hasRole('super-admin')) {
                    return redirect()->route('admin.dashboard');
                }

                Auth::logout();
                return back()->withErrors(['email' => 'Access denied. Only super admin can login.']);
            }

            return back()->withErrors(['email' => 'Invalid credentials.']);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
