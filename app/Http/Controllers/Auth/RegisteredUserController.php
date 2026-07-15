<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'role'       => $request->role,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'password'   => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route($this->dashboardRoute($user->role));
    }

    private function dashboardRoute(string $role): string
    {
        return match ($role) {
            'patient'          => 'patient.dashboard',
            'doctor'           => 'doctor.dashboard',
            'nurse'            => 'nurse.dashboard',
            'therapist'        => 'therapist.dashboard',
            'hospital_admin'   => 'hospital.dashboard',
            'lab_admin'        => 'lab.dashboard',
            'pharmacy_admin'   => 'pharmacy.dashboard',
            'system_admin'     => 'admin.dashboard',
            default            => 'patient.dashboard',
        };
    }
}
