@extends('layouts.patient')
@section('title', 'Appointments — AfyaConnect')

@section('extra-styles')
<style>
/* datetime-local matches all other inputs */
input[type="datetime-local"] {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-family: inherit;
    font-size: 14px;
    color: var(--text);
    background: var(--bg);
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
}
input[type="datetime-local"]:focus {
    border-color: var(--green);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(24,162,88,0.1);
}
.fee-notice {
    display: none;
    margin-top: 6px;
    padding: 8px 12px;
    background: var(--green-soft);
    border: 1px solid var(--green-border);
    border-radius: 8px;
    font-size: 13px;
    color: var(--green-dark);
}
.btn-sm {
    padding: 5px 12px !important;
    font-size: 12px !important;
    border-radius: 8px !important;
    white-space: nowrap;
    line-height: 1.4;
}
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Appointments</h1>
    <p>Book and manage your clinic appointments.</p>
</div>

<x-alerts />

{{-- ── Booking Form ───────────────────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-head">
        <h3>Book an appointment</h3>
    </div>

    <x-validation-errors />

    <form method="POST" action="{{ route('patient.appointments.store') }}">
        @csrf

        <div class="form-group">
            <label>Facility / Hospital <span style="color:#dc2626;">*</span></label>
            <select name="facility_id" id="facility_id" required
                    class="{{ $errors->has('facility_id') ? 'is-invalid' : '' }}"
                    onchange="showFee(this)">
                <option value="">Select facility...</option>
                @foreach ($facilities as $facility)
                    <option value="{{ $facility->id }}"
                            data-fee="{{ (float) $facility->consultation_fee }}"
                            {{ old('facility_id') == $facility->id ? 'selected' : '' }}>
                        {{ $facility->name }} ({{ ucfirst($facility->type) }})
                    </option>
                @endforeach
            </select>
            @error('facility_id') <div class="error-msg">{{ $message }}</div> @enderror
            <div class="fee-notice" id="fee-notice"></div>
        </div>

        <div class="form-group">
            <label>Preferred date &amp; time <span style="color:#dc2626;">*</span></label>
            <input type="datetime-local" name="scheduled_at"
                   value="{{ old('scheduled_at') }}"
                   min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                   class="{{ $errors->has('scheduled_at') ? 'is-invalid' : '' }}" required>
            @error('scheduled_at') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Notes (optional)</label>
            <textarea name="notes" rows="3" placeholder="Describe your symptoms or reason for visit...">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn-primary">Book appointment</button>
    </form>
</div>

{{-- ── Upcoming Appointments ──────────────────────────────────────────────── --}}
<div class="card" style="padding:0; overflow:hidden; margin-bottom:24px;">
    <div class="card-head" style="padding:16px 20px; margin-bottom:0; border-bottom:1px solid var(--border);">
        <h3>Upcoming ({{ $upcoming->count() }})</h3>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Facility</th>
                    <th>Date &amp; Time</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($upcoming as $appt)
                    <tr>
                        <td style="font-weight:600;">{{ $appt->facility?->name ?? '—' }}</td>
                        <td style="white-space:nowrap;">{{ $appt->scheduled_at?->format('D, d M Y H:i') }}</td>
                        <td style="white-space:nowrap;">
                            @if ($appt->consultation_fee > 0)
                                TZS {{ number_format((float) $appt->consultation_fee, 0) }}
                            @else
                                <span style="color:var(--muted);">—</span>
                            @endif
                        </td>
                        <td><x-status-badge :status="$appt->status" /></td>
                        <td>
                            @php $pay = $appt->payment @endphp
                            @if ($pay)
                                @if ($pay->status === 'paid')
                                    <span class="badge badge-green">Paid</span>
                                @elseif ($pay->status === 'pending')
                                    <span class="badge" style="background:#fefce8;color:#a16207;">Unpaid</span>
                                @elseif ($pay->status === 'failed')
                                    <span class="badge badge-red">Failed</span>
                                @else
                                    <span class="badge badge-gray">{{ ucfirst($pay->status) }}</span>
                                @endif
                            @elseif ($appt->consultation_fee > 0)
                                <span class="badge" style="background:#fefce8;color:#a16207;">Unpaid</span>
                            @else
                                <span style="color:var(--muted);">—</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap; width:1%;">
                            <div style="display:flex; gap:6px; align-items:center; justify-content:flex-end;">
                                @if ($pay && $pay->status === 'pending')
                                    <a href="{{ route('payments.show', $pay) }}" class="btn-primary btn-sm" style="text-decoration:none;">Pay Now</a>
                                @elseif ($pay && $pay->status === 'failed')
                                    <a href="{{ route('payments.show', $pay) }}" class="btn-outline btn-sm" style="color:#dc2626; border-color:#fca5a5; text-decoration:none;">Retry</a>
                                @endif
                                @if (in_array($appt->status, ['pending','confirmed']))
                                    <form method="POST" action="{{ route('patient.appointments.cancel', $appt) }}" style="display:contents;">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-outline btn-sm"
                                                style="color:#dc2626; border-color:#fca5a5;"
                                                onclick="return confirm('Cancel this appointment?')">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:var(--muted); padding:32px;">
                            No upcoming appointments.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── Past / Completed ───────────────────────────────────────────────────── --}}
<div class="card" style="padding:0; overflow:hidden;">
    <div class="card-head" style="padding:16px 20px; margin-bottom:0; border-bottom:1px solid var(--border);">
        <h3>Past / Completed</h3>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Facility</th>
                    <th>Date &amp; Time</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th>Payment</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($past as $appt)
                    @php $pay = $appt->payment @endphp
                    <tr>
                        <td style="font-weight:600;">{{ $appt->facility?->name ?? '—' }}</td>
                        <td style="color:var(--muted); white-space:nowrap;">{{ $appt->scheduled_at?->format('D, d M Y H:i') }}</td>
                        <td style="white-space:nowrap;">
                            @if ($appt->consultation_fee > 0)
                                TZS {{ number_format((float) $appt->consultation_fee, 0) }}
                            @else
                                <span style="color:var(--muted);">—</span>
                            @endif
                        </td>
                        <td><x-status-badge :status="$appt->status" /></td>
                        <td>
                            @if ($pay)
                                @if ($pay->status === 'paid')
                                    <span class="badge badge-green">Paid</span>
                                @else
                                    <span class="badge badge-gray">{{ ucfirst($pay->status) }}</span>
                                @endif
                            @else
                                <span style="color:var(--muted);">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--muted); padding:32px;">
                            No completed appointments yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>
function showFee(select) {
    const opt    = select.options[select.selectedIndex];
    const fee    = parseFloat(opt?.dataset?.fee || 0);
    const notice = document.getElementById('fee-notice');
    if (fee > 0) {
        notice.textContent = 'Consultation fee: TZS ' + fee.toLocaleString() + ' — you will be prompted to pay after booking.';
        notice.style.display = 'block';
    } else {
        notice.style.display = 'none';
    }
}
// Show fee for pre-selected value on validation failure
document.addEventListener('DOMContentLoaded', function () {
    const sel = document.getElementById('facility_id');
    if (sel && sel.value) showFee(sel);
});
</script>
@endsection
