@extends('layouts.admin')
@section('title', 'Users — AfyaConnect Admin')

@section('content')

<div class="page-header">
    <h1>Users</h1>
</div>

<div style="display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap;">
    @foreach (['','patient','doctor','nurse','therapist','hospital_admin','lab_admin','pharmacy_admin','system_admin'] as $r)
        <a href="{{ route('admin.users', $r ? ['role' => $r] : []) }}"
           style="padding:7px 14px; border-radius:20px; font-size:13px; font-weight:500; border:1.5px solid {{ $role === $r || ($r === '' && !$role) ? '#16a34a' : '#e5e7eb' }}; background:{{ $role === $r || ($r === '' && !$role) ? '#f0fdf4' : '#fff' }}; color:{{ $role === $r || ($r === '' && !$role) ? '#16a34a' : '#374151' }}; text-decoration:none;">
            {{ $r ? ucfirst(str_replace('_', ' ', $r)) : 'All' }}
        </a>
    @endforeach
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td style="font-weight:600;">{{ $u->first_name }} {{ $u->last_name }}</td>
                    <td style="color:#6b7280;">{{ $u->email }}</td>
                    <td style="color:#6b7280;">{{ $u->phone ?? '—' }}</td>
                    <td><span class="badge badge-gray" style="text-transform:capitalize;">{{ str_replace('_',' ',$u->role) }}</span></td>
                    <td style="color:#6b7280; white-space:nowrap;">{{ $u->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#6b7280; padding:32px;">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:14px 20px;">{{ $users->links() }}</div>
</div>

@endsection
