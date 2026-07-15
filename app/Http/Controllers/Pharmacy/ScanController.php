<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index(Request $request)
    {
        return view('pharmacy.scan');
    }

    /** POST from scan form — redirect to the prescription show page. */
    public function lookup(Request $request)
    {
        $ref = strtoupper(trim($request->input('ref', '')));

        if (! $ref) {
            return back()->with('error', 'Please enter a request reference.');
        }

        return redirect()->route('pharmacy.scripts.show', $ref);
    }
}
