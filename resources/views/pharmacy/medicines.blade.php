@extends('layouts.pharmacy')
@section('title', 'Medicines — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Medicines</h1>
        @if ($pharmacy)
            <p style="font-size:14px; color:#6b7280; margin:2px 0 0;">{{ $pharmacy->name }}</p>
        @endif
    </div>
</div>

@if (! $pharmacy)
    <div class="card" style="text-align:center; padding:40px; color:#6b7280;">
        No pharmacy is linked to your account.
    </div>
@elseif ($medicines->isEmpty())
    <div class="card" style="text-align:center; padding:40px; color:#6b7280;">
        No medicines listed for {{ $pharmacy->name }} yet.
    </div>
@else

<div class="card" style="padding:0; overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Medicine</th>
                <th>Category</th>
                <th>Unit</th>
                <th>Price (TZS)</th>
                <th>Stock</th>
                <th>Rx required</th>
                <th>Active</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($medicines as $med)
                <tr>
                    <td>
                        <div style="font-weight:700;">{{ $med->name }}</div>
                        @if ($med->description)
                            <div style="font-size:12px; color:#6b7280; max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $med->description }}</div>
                        @endif
                    </td>
                    <td style="font-size:13px; color:#6b7280;">{{ $med->category ?? '—' }}</td>
                    <td style="font-size:13px;">{{ $med->unit }}</td>
                    <td style="font-weight:600;">{{ number_format($med->price) }}</td>
                    <td>
                        @if ($med->stock <= 10)
                            <span style="color:#dc2626; font-weight:700;">{{ $med->stock }}</span>
                            <span style="font-size:11px; color:#dc2626;">low</span>
                        @else
                            {{ $med->stock }}
                        @endif
                    </td>
                    <td>
                        @if ($med->requires_prescription)
                            <span class="badge badge-blue">Yes</span>
                        @else
                            <span class="badge badge-gray">No</span>
                        @endif
                    </td>
                    <td>
                        @if ($med->is_active)
                            <span class="badge badge-green">Active</span>
                        @else
                            <span class="badge badge-red">Inactive</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding:14px 20px;">{{ $medicines->links() }}</div>
</div>

@endif

@endsection
