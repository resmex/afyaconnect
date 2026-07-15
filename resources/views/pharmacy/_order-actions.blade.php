{{--
    Reusable status-action buttons for a single MedicineRequest row.
    Expects: $req (MedicineRequest instance)
--}}
<div style="display:flex; gap:5px; flex-wrap:wrap; justify-content:flex-end;">
    @if ($req->status === 'pending')
        <form method="POST" action="{{ route('pharmacy.requests.accept', $req) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-primary" style="padding:5px 10px; font-size:12px;">Accept</button>
        </form>
        <form method="POST" action="{{ route('pharmacy.requests.reject', $req) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-outline" style="padding:5px 10px; font-size:12px; color:#dc2626; border-color:#fca5a5;">Reject</button>
        </form>

    @elseif ($req->status === 'accepted')
        <form method="POST" action="{{ route('pharmacy.requests.processing', $req) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-primary" style="padding:5px 10px; font-size:12px;">Start processing</button>
        </form>

    @elseif ($req->status === 'processing')
        <form method="POST" action="{{ route('pharmacy.requests.ready', $req) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-primary" style="padding:5px 10px; font-size:12px;">Mark ready</button>
        </form>

    @elseif ($req->status === 'ready_for_pickup')
        <form method="POST" action="{{ route('pharmacy.requests.out-for-delivery', $req) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-primary" style="padding:5px 10px; font-size:12px;">Out for delivery</button>
        </form>
        <form method="POST" action="{{ route('pharmacy.requests.complete', $req) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-outline" style="padding:5px 10px; font-size:12px;">Picked up</button>
        </form>

    @elseif ($req->status === 'out_for_delivery')
        <form method="POST" action="{{ route('pharmacy.requests.complete', $req) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-primary" style="padding:5px 10px; font-size:12px;">Mark delivered</button>
        </form>
    @endif
</div>
