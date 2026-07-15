<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\LabBooking;
use App\Models\LabTest;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $tests = LabTest::with('lab')->latest()->paginate(20);
        return view('lab.tests', compact('tests'));
    }

    public function show(Request $request, string $id)
    {
        $test = LabTest::with('lab')->findOrFail($id);
        return view('lab.test-show', compact('test'));
    }

    public function upload(Request $request, string $id)
    {
        $request->validate([
            'result_file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ]);

        $booking = LabBooking::findOrFail($id);

        $path = $request->file('result_file')->store('lab-results', 'local');
        $booking->update(['result_file_path' => $path, 'status' => 'completed']);

        return redirect()->route('lab.tests.show', $id)
            ->with('success', "Result for booking #{$id} uploaded and sent to patient.");
    }
}
