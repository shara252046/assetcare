<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:100']);

        // LOCAL TEST MODE: email lagbe na, link shorashori page e dekhabe
        if (app()->environment('local') && config('app.debug')) {
            $user = User::where('email', $data['email'])->where('role', 'admin')->first();

            if (! $user) {
                return back()
                    ->withErrors(['email' => 'No admin account found with this email. (This message is shown only in local test mode.)'])
                    ->withInput();
            }

                   $token = Password::createToken($user);

            return back()->with('dev_link', route('password.reset', ['token' => $token, 'email' => $user->email]));
        }

        // PRODUCTION: email e link pathabe. Account ache kina seta bole dei na.
        try {
            Password::sendResetLink(['email' => $data['email'], 'role' => 'admin']);
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('status', 'If an admin account exists for that email, a password reset link has been sent. Please check your inbox and spam folder. The link is valid for 60 minutes.');
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|max:100',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $status = Password::reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $data['token'],
                'role' => 'admin',
            ],
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password, // User model e 'hashed' cast ache
                    'remember_token' => Str::random(60),
                ])->save();

                // Onno shob device theke logout (database session hole)
                if (config('session.driver') === 'database') {
                    DB::table(config('session.table', 'sessions'))->where('user_id', $user->getAuthIdentifier())->delete();
                }

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Your password has been reset. Please sign in with your new password.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
    }
}