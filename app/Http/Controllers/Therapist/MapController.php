<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $activeJob = $user->assignedServiceRequests()
            ->whereIn('status', ['accepted', 'on_the_way', 'arrived'])
            ->latest()
            ->first();

        return view('therapist.map', compact('user', 'activeJob'));
    }
}
