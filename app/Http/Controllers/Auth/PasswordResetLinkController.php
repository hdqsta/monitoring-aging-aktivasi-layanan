<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withInput($request->only('email'))
                        ->withErrors(['email' => __('passwords.user')]);
        }

        // Generate the token and store it in database
        $token = Password::getRepository()->create($user);

        // Construct the reset URL
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $request->email,
        ]);

        return back()->with('status', 'Tautan reset password berhasil dibuat!')
                    ->with('reset_link', $resetUrl);
    }
}
