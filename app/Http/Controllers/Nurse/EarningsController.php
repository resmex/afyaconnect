<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Services\EarningsService;
use Illuminate\Http\Request;

class EarningsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'nurse', 403);

        $earnings = (new EarningsService)->forProvider($user);

        return view('nurse.earnings', array_merge(['user' => $user], $earnings));
    }
}
