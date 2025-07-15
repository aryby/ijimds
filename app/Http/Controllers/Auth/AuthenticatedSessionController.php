<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        $user = $request->user();
        
        // Debug logging
        Log::info('User login successful', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'user_name' => $user->name
        ]);
        
        if ($user->role === 'admin' || $user->role === 'editor') {
            Log::info('Redirecting admin/editor to admin dashboard');
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role === 'reviewer') {
            Log::info('Redirecting reviewer to reviewer dashboard');
            return redirect()->intended(route('reviewer.dashboard'));
        } else {
            Log::info('Redirecting user to author dashboard');
            return redirect()->intended(route('author.dashboard'));
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
