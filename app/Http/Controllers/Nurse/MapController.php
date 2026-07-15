<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\HomeServiceRequest;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'nurse', 403);

        $job = HomeServiceRequest::with('patient')
            ->where('provider_id', $user->id)
            ->whereIn('status', ['accepted', 'on_the_way'])
            ->latest()
            ->first();

        return view('nurse.map', [
            'user' => $user,
            'job' => $job,
        ]);
    }
}