<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\SavedAddressRequest;
use App\Models\SavedAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SavedAddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->savedAddresses()->orderByDesc('is_default')->orderByDesc('is_favourite')->latest()->get();
        return view('patient.saved-addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('patient.saved-addresses.create');
    }

    public function store(SavedAddressRequest $request)
    {
        try {
            $data = $request->validated();
            $data['user_id'] = $request->user()->id;

            // If marked as default, unset previous default
            if (!empty($data['is_default'])) {
                $request->user()->savedAddresses()->update(['is_default' => false]);
            }

            SavedAddress::create($data);

            return redirect()->route('patient.addresses.index')->with('success', 'Address saved successfully.');
        } catch (\Exception $e) {
            Log::error('Saved address creation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not save address. Please try again.')->withInput();
        }
    }

    public function edit(SavedAddress $address, Request $request)
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('patient.saved-addresses.edit', compact('address'));
    }

    public function update(SavedAddressRequest $request, SavedAddress $address)
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        try {
            $data = $request->validated();

            if (!empty($data['is_default'])) {
                $request->user()->savedAddresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }

            $address->update($data);

            return redirect()->route('patient.addresses.index')->with('success', 'Address updated.');
        } catch (\Exception $e) {
            Log::error('Saved address update failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not update address. Please try again.')->withInput();
        }
    }

    public function destroy(SavedAddress $address, Request $request)
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        try {
            $address->delete();
            return redirect()->route('patient.addresses.index')->with('success', 'Address deleted.');
        } catch (\Exception $e) {
            Log::error('Saved address deletion failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not delete address.');
        }
    }

    public function setDefault(SavedAddress $address, Request $request)
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->user()->savedAddresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default address updated.');
    }

    public function toggleFavourite(SavedAddress $address, Request $request)
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $address->update(['is_favourite' => !$address->is_favourite]);

        return back()->with('success', $address->is_favourite ? 'Marked as favourite.' : 'Removed from favourites.');
    }
}
