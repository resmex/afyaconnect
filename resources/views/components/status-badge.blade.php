@props(['status'])

@php
$map = [
    'pending'          => ['badge-gray',  __('messages.status_pending')],
    'accepted'         => ['badge-blue',  __('messages.status_accepted')],
    'confirmed'        => ['badge-blue',  __('messages.status_confirmed')],
    'rejected'         => ['badge-red',   __('messages.status_rejected')],
    'on_the_way'       => ['badge-blue',  __('messages.status_on_the_way')],
    'arrived'          => ['badge-blue',  __('messages.status_arrived')],
    'completed'        => ['badge-green', __('messages.status_completed')],
    'cancelled'        => ['badge-red',   __('messages.status_cancelled')],
    'sample_collected' => ['badge-blue',  __('messages.status_sample_collected')],
    'processing'       => ['badge-blue',  __('messages.status_processing')],
    'preparing'        => ['badge-blue',  __('messages.status_preparing')],
    'out_for_delivery' => ['badge-blue',  __('messages.status_out_for_delivery')],
    'delivered'        => ['badge-green', __('messages.status_delivered')],
    'ready'            => ['badge-green', __('messages.status_ready')],
];

[$cls, $label] = $map[$status] ?? ['badge-gray', ucfirst($status)];
@endphp

<span class="badge {{ $cls }}">{{ $label }}</span>
