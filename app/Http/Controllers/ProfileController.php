<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(ProfileUpdateRequest $request, FileUploadService $uploader): RedirectResponse
    {
        $user = $request->user();

        try {
            if ($request->hasFile('profile_photo')) {
                $oldPath  = $user->profile_photo ? 'profile-photos/' . $user->profile_photo : null;
                $filename = $uploader->replace($oldPath, $request->file('profile_photo'), 'profile-photos');
                $user->profile_photo = $filename;
            }

            $user->first_name     = $request->validated('first_name');
            $user->last_name      = $request->validated('last_name');
            $user->phone          = $request->validated('phone');
            $user->email          = $request->validated('email');
            $user->date_of_birth  = $request->validated('date_of_birth') ?: null;
            $user->blood_group    = $request->validated('blood_group') ?: null;
            $user->insurance_info = $request->validated('insurance_info') ?: null;
            $user->save();

            return redirect()->route('profile.edit')->with('status', 'Profile updated successfully.');
        } catch (\Exception $e) {
            Log::error('Profile update failed', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
            return back()->with('error', 'Could not update profile. Please try again.')->withInput();
        }
    }
}
