<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route($this->dashboardRoute($request->user()->role), absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function dashboardRoute(string $role): string
    {
        return match ($role) {
            'patient'        => 'patient.dashboard',
            'doctor'         => 'doctor.dashboard',
            'nurse'          => 'nurse.dashboard',
            'therapist'      => 'therapist.dashboard',
            'hospital_admin' => 'hospital.dashboard',
            'lab_admin'      => 'lab.dashboard',
            'pharmacy_admin' => 'pharmacy.dashboard',
            'system_admin'   => 'admin.dashboard',
            default          => 'patient.dashboard',
        };
    }
}
