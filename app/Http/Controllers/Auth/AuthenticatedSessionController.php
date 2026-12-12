<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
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

        // return redirect()->intended(route('dashboard', absolute: false));

        $user = Auth::user();
        if ($user) {
            if ($user->hasRoles(['super-admin', 'admin', 'monitoring-and-evaluation-officer'])) {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($user->hasRole('participant')) {
                return redirect()->intended(route('participant.dashboard'));
            } elseif ($user->hasRole('student')) {
                return redirect()->intended(route('student.dashboard'));
            } elseif ($user->hasRole('instructor')) {
                return redirect()->intended(route('instructor.dashboard'));
            } elseif ($user->hasRoles(['sponsor', 'exhibitor', 'partner'])) {
                return redirect()->intended(route('instructor.dashboard'));
            } elseif ($user->hasRole('communications-officer')) {
                return redirect()->intended(route('communications.dashboard'));
            } else {
                Session::flash('danger', 'Something went wrong');
                return redirect()->back();
            }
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
