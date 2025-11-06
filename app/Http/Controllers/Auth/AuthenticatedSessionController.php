<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request): View
    {
        $tenant = $request->attributes->get('tenant');
        return view('auth.login', compact('tenant'));
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $tenant = $request->attributes->get('tenant');
        
        $request->authenticate();

        $user = Auth::user();
        
        // Check if user belongs to this tenant (unless super admin)
        if ($tenant && $user->tenant_id !== $tenant->id && !$user->hasRole('super_admin')) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'You do not have access to this tenant.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}