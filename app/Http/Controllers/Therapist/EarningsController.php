<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Services\EarningsService;
use Illuminate\Http\Request;

class EarningsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $earnings = (new EarningsService)->forProvider($user);

        return view('therapist.earnings', array_merge(['user' => $user], $earnings));
    }
}
