@extends('layouts.patient')
@section('title', 'My Addresses — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Saved addresses</h1>
        <p>Manage your service locations for appointments and deliveries.</p>
    </div>
    <a href="{{ route('patient.addresses.create') }}" class="btn-primary" style="text-decoration:none;">+ Add address</a>
</div>

<x-alerts />

@forelse ($addresses as $address)
    <x-saved-address-card :address="$address" />
@empty
    <x-empty-state
        message="You have no saved addresses yet. Add one to speed up bookings and service requests."
        icon="🏡"
    />
@endforelse

@endsection
