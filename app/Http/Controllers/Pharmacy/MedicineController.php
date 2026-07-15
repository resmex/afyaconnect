<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Pharmacy;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $user     = $request->user();
        $pharmacy = Pharmacy::where('admin_user_id', $user->id)->first();

        $medicines = Medicine::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(30);

        return view('pharmacy.medicines', compact('medicines', 'pharmacy'));
    }
}
