<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    /**
     * Save the user's GPS location to session and update user record.
     */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lat = (float) $request->latitude;
        $lng = (float) $request->longitude;

        // Always store in session (works for guests too)
        $request->session()->put('user_latitude', $lat);
        $request->session()->put('user_longitude', $lng);

        // If authenticated, also persist to the user record
        if ($user = $request->user()) {
            try {
                $user->update(['latitude' => $lat, 'longitude' => $lng]);
            } catch (\Exception $e) {
                Log::error('Failed to update user location', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            }
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back();
    }
}
