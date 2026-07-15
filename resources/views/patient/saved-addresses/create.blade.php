@extends('layouts.patient')
@section('title', 'Add Address — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Add a new address</h1>
    <p>This address can be used when requesting services.</p>
</div>

<div style="max-width:640px;">
    <div class="card">
        <x-validation-errors />
        <x-alerts />

        <form method="POST" action="{{ route('patient.addresses.store') }}">
            @csrf

            <div class="form-group">
                <label>Label <span style="color:#dc2626;">*</span></label>
                <input type="text" name="label" value="{{ old('label') }}" placeholder="e.g. Home, Office, Mum's place" required class="{{ $errors->has('label') ? 'is-invalid' : '' }}">
                @error('label') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label>Recipient name (if for someone else)</label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name') }}" placeholder="Full name">
                    @error('recipient_name') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Recipient phone</label>
                    <input type="tel" name="recipient_phone" value="{{ old('recipient_phone') }}" placeholder="+255 7XX XXX XXX">
                    @error('recipient_phone') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Relationship</label>
                <select name="relationship">
                    <option value="">— Select if for someone else —</option>
                    @foreach (['self','parent','child','sibling','spouse','friend','other'] as $rel)
                        <option value="{{ $rel }}" {{ old('relationship') === $rel ? 'selected' : '' }}>{{ ucfirst($rel) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Full address <span style="color:#dc2626;">*</span></label>
                <input type="text" name="formatted_address" id="formatted_address" value="{{ old('formatted_address') }}" placeholder="Full address — use the map to pin your location" required>
                @error('formatted_address') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label>Region</label>
                    <input type="text" name="region" value="{{ old('region') }}" placeholder="e.g. Dar es Salaam">
                </div>
                <div class="form-group">
                    <label>District</label>
                    <input type="text" name="district" value="{{ old('district') }}" placeholder="e.g. Kinondoni">
                </div>
                <div class="form-group">
                    <label>Ward</label>
                    <input type="text" name="ward" value="{{ old('ward') }}" placeholder="e.g. Mikocheni B">
                </div>
                <div class="form-group">
                    <label>Street</label>
                    <input type="text" name="street" value="{{ old('street') }}" placeholder="e.g. Msasani Road">
                </div>
            </div>

            <div class="form-group">
                <label>Landmark</label>
                <input type="text" name="landmark" value="{{ old('landmark') }}" placeholder="e.g. Near Total petrol station">
            </div>

            {{-- Hidden lat/lng set by map --}}
            <input type="hidden" name="latitude"  id="latitude"  value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

            <div class="form-group">
                <label>Pick location on map <span style="color:#dc2626;">*</span></label>
                <x-map-location-picker lat-field="latitude" lng-field="longitude" address-field="formatted_address" />
                @error('latitude')  <div class="error-msg">{{ $message }}</div> @enderror
                @error('longitude') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Medical notes (visible to providers)</label>
                <textarea name="medical_notes" rows="2" placeholder="e.g. Gate is normally closed, ring the bell. Patient uses wheelchair.">{{ old('medical_notes') }}</textarea>
            </div>

            <div style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
                <input type="checkbox" name="is_default" id="is_default" value="1" {{ old('is_default') ? 'checked' : '' }} style="width:15px;height:15px;accent-color:#18a258;">
                <label for="is_default" style="margin:0; font-size:13.5px; font-weight:400;">Set as default address</label>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn-primary">Save address</button>
                <a href="{{ route('patient.addresses.index') }}" class="btn-outline" style="text-decoration:none;">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
