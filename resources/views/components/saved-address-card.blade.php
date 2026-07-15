@props(['address'])

<div class="card" style="margin-bottom:14px; position:relative;">
    @if ($address->is_default)
        <span class="badge badge-green" style="position:absolute; top:16px; right:16px;">Default</span>
    @elseif ($address->is_favourite)
        <span style="position:absolute; top:16px; right:16px; font-size:18px;" title="Favourite">⭐</span>
    @endif

    <div style="font-size:15px; font-weight:700; margin-bottom:4px;">{{ $address->label }}</div>
    @if ($address->recipient_name && $address->recipient_name !== auth()->user()->name)
        <div style="font-size:13px; color:#6b7280; margin-bottom:4px;">
            For: {{ $address->recipient_name }}
            @if ($address->relationship) ({{ $address->relationship }}) @endif
        </div>
    @endif
    <div style="font-size:13.5px; color:#374151; margin-bottom:10px;">{{ $address->formatted_address }}</div>
    @if ($address->landmark)
        <div style="font-size:12.5px; color:#9ca3af; margin-bottom:10px;">Near: {{ $address->landmark }}</div>
    @endif

    <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <a href="{{ route('patient.addresses.edit', $address) }}" class="btn-outline" style="padding:8px 14px; font-size:13px;">Edit</a>

        @if (!$address->is_default)
            <form method="POST" action="{{ route('patient.addresses.default', $address) }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="btn-outline" style="padding:8px 14px; font-size:13px;">Set default</button>
            </form>
        @endif

        <form method="POST" action="{{ route('patient.addresses.favourite', $address) }}" style="display:inline;">
            @csrf @method('PATCH')
            <button type="submit" class="btn-outline" style="padding:8px 14px; font-size:13px;">
                {{ $address->is_favourite ? 'Unfavourite' : '⭐ Favourite' }}
            </button>
        </form>

        <form method="POST" action="{{ route('patient.addresses.destroy', $address) }}" style="display:inline;"
              onsubmit="return confirm('Delete this address?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-outline" style="padding:8px 14px; font-size:13px; color:#dc2626; border-color:#fca5a5;">Delete</button>
        </form>
    </div>
</div>
