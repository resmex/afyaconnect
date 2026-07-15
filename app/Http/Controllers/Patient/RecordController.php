<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    // Shows the Health Records page (stats + timeline)
    public function index(Request $request)
    {
        $user = $request->user();

        // TODO: replace with real counts once medical_records/prescriptions tables have data, e.g.
        // $stats = [
        //     'visits'        => $user->appointments()->where('status','completed')->count(),
        //     'prescriptions' => $user->prescriptions()->count(),
        //     'labResults'    => $user->medicalRecords()->whereNotNull('lab_result')->count(),
        // ];

        return view('patient.records', [
            'stats' => [
                'visits'        => 12,
                'prescriptions' => 8,
                'labResults'    => 5,
            ],
        ]);
    }
}