<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultController extends Controller
{
    // Shows the video consult page (video call + chat + issue prescription modal)
    public function show(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'doctor', 403);

        // TODO: once you wire up a real video call SDK (e.g. Twilio, Agora),
        // pass the room token and the real patient/appointment here instead
        // of relying on the view's built-in demo data.

        return view('doctor.consult');
    }
}