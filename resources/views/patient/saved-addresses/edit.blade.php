@extends('layouts.patient')
@section('title', 'Edit Address — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Edit address</h1>
</div>

<div style="max-width:640px;">
    <div class="card">
        <x-validation-errors />
        <x-alerts />

        <form method="POST" action="{{ route('patient.addresses.update', $address) }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Label <span style="color:#dc2626;">*</span></label>
                <input type="text" name="label" value="{{ old('label', $address->label) }}" required>
                @error('label') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label>Recipient name</label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name', $address->recipient_name) }}">
                </div>
                <div class="form-group">
                    <label>Recipient phone</label>
                    <input type="tel" name="recipient_phone" value="{{ old('recipient_phone', $address->recipient_phone) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Relationship</label>
                <select name="relationship">
                    <option value="">— None —</option>
                    @foreach (['self','parent','child','sibling','spouse','friend','other'] as $rel)
                        <option value="{{ $rel }}" {{ old('relationship', $address->relationship) === $rel ? 'selected' : '' }}>{{ ucfirst($rel) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Full address <span style="color:#dc2626;">*</span></label>
                <input type="text" name="formatted_address" id="formatted_address" value="{{ old('formatted_address', $address->formatted_address) }}" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label>Region</label>
                    <input type="text" name="region" value="{{ old('region', $address->region) }}">
                </div>
                <div class="form-group">
                    <label>District</label>
                    <input type="text" name="district" value="{{ old('district', $address->district) }}">
                </div>
                <div class="form-group">
                    <label>Ward</label>
                    <input type="text" name="ward" value="{{ old('ward', $address->ward) }}">
                </div>
                <div class="form-group">
                    <label>Street</label>
                    <input type="text" name="street" value="{{ old('street', $address->street) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Landmark</label>
                <input type="text" name="landmark" value="{{ old('landmark', $address->landmark) }}">
            </div>

            <input type="hidden" name="latitude"  id="latitude"  value="{{ old('latitude', $address->latitude) }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $address->longitude) }}">

            <div class="form-group">
                <label>Update location on map</label>
                <x-map-location-picker lat-field="latitude" lng-field="longitude" address-field="formatted_address"
                    :default-lat="$address->latitude" :default-lng="$address->longitude" />
            </div>

            <div class="form-group">
                <label>Medical notes</label>
                <textarea name="medical_notes" rows="2">{{ old('medical_notes', $address->medical_notes) }}</textarea>
            </div>

            <div style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
                <input type="checkbox" name="is_default" id="is_default" value="1" {{ old('is_default', $address->is_default) ? 'checked' : '' }} style="width:15px;height:15px;accent-color:#18a258;">
                <label for="is_default" style="margin:0; font-size:13.5px; font-weight:400;">Set as default</label>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn-primary">Update address</button>
                <a href="{{ route('patient.addresses.index') }}" class="btn-outline" style="text-decoration:none;">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
