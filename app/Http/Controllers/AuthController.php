<?php

namespace App\Http\Controllers;

use App\Models\Technician;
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
            'email' => 'required|email',
            'password' => 'required|string',
            'login_as' => 'nullable|in:admin,technician',
        ]);

        // /tech/login route theke ashle shobshomoy technician
        $as = $request->routeIs('tech.login.attempt') ? 'technician' : ($data['login_as'] ?? 'admin');

        if ($as === 'technician') {
            $tech = Technician::where('email', $data['email'])->first();

            if ($tech && $tech->password && Hash::check($data['password'], $tech->password)) {
                $request->session()->regenerate();
                $request->session()->put('technician_id', $tech->id);

                return redirect()->route('tech.tickets');
            }

            return back()->withErrors(['email' => 'Technician Email or Password is not correct.'])->onlyInput('email');
        }

        // Admin: role 'admin' na hole login hobe na
        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'admin',
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Admin Email or Password is not correct.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}