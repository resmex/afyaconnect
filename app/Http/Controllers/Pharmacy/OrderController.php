<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\MedicineRequest;
use App\Models\Pharmacy;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user     = $request->user();
        $pharmacy = Pharmacy::where('admin_user_id', $user->id)->first();
        $status   = $request->query('status');

        $validStatuses = ['pending', 'accepted', 'processing', 'ready_for_pickup', 'out_for_delivery', 'completed', 'rejected', 'cancelled'];

        $orders = MedicineRequest::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))
            ->with(['patient', 'medicine'])
            ->when($status && in_array($status, $validStatuses), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->appends($request->only('status'));

        $counts = [];
        foreach ($validStatuses as $s) {
            $counts[$s] = MedicineRequest::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))
                ->where('status', $s)->count();
        }

        return view('pharmacy.orders', compact('orders', 'pharmacy', 'status', 'counts'));
    }
}
