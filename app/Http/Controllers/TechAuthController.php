<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TechAuthController extends Controller
{
    public function showLogin()
    {
        return redirect()->route('login', ['as' => 'technician']);
    }

    // login method lagbe na, AuthController e chole geche

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}