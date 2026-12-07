<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TechAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        // আগে থেকেই Login করা থাকলে সরাসরি নিজের Ticket-এর পেজে
        if ($request->session()->has('technician_id')) {
            return redirect()->route('tech.tickets');
        }

        return view('tech-login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $tech = Technician::where('email', $data['email'])->first();

        if ($tech && $tech->password && Hash::check($data['password'], $tech->password)) {
            $request->session()->regenerate();
            $request->session()->put('technician_id', $tech->id);

            return redirect()->route('tech.tickets');
        }

        return back()->withErrors(['email' => 'Email বা Password ভুল।'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('tech.login');
    }
}