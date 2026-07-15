@props(['status'])

@php
$map = [
    'pending'          => ['badge-gray',  'Pending'],
    'accepted'         => ['badge-blue',  'Accepted'],
    'confirmed'        => ['badge-blue',  'Confirmed'],
    'rejected'         => ['badge-red',   'Rejected'],
    'on_the_way'       => ['badge-blue',  'On the way'],
    'arrived'          => ['badge-blue',  'Arrived'],
    'completed'        => ['badge-green', 'Completed'],
    'cancelled'        => ['badge-red',   'Cancelled'],
    'sample_collected' => ['badge-blue',  'Sample collected'],
    'processing'       => ['badge-blue',  'Processing'],
    'preparing'        => ['badge-blue',  'Preparing'],
    'out_for_delivery' => ['badge-blue',  'Out for delivery'],
    'delivered'        => ['badge-green', 'Delivered'],
    'ready'            => ['badge-green', 'Ready'],
];

[$cls, $label] = $map[$status] ?? ['badge-gray', ucfirst($status)];
@endphp

<span class="badge {{ $cls }}">{{ $label }}</span>
