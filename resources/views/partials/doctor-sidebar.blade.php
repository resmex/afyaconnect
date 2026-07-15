{{--
    Doctor sidebar navigation.
    Same visual pattern as the patient sidebar, but with doctor-specific
    nav items and a doctor user card at the bottom.
--}}

<aside class="sidebar">

    <div class="sidebar-top">

        <a href="{{ route('doctor.dashboard') }}" class="sidebar-logo">
            <span class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            </span>
            <span class="logo-text">AfyaConnect</span>
        </a>

        <div class="sidebar-section-label">Doctor</div>

        @php
    $navItems = [
        ['doctor.dashboard', '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>', 'Home'],

        ['doctor.appointments', '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>', 'Visits'],

        ['doctor.scripts', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/>', 'Scripts'],

        ['doctor.earnings', '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>', 'Earnings'],
        ['profile.edit', '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>', 'Profile'],
    ];
@endphp

        <ul class="nav-list">
            @foreach ($navItems as [$routeName, $iconPath, $label])
                <li>
                    <a href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                       class="nav-item {{ request()->routeIs($routeName) ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            {!! $iconPath !!}
                        </svg>
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

    </div>

    <div class="sidebar-bottom">
        <div class="user-mini">
            @if (auth()->user()->profile_photo)
                <img src="{{ Storage::url('profile-photos/'.auth()->user()->profile_photo) }}"
                     alt="" class="user-avatar" style="object-fit:cover;">
            @else
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->first_name ?? 'D', 0, 1)) }}</div>
            @endif
            <div class="user-mini-text">
                <div class="user-mini-name">Dr. {{ auth()->user()->first_name ?? 'Amina' }} {{ auth()->user()->last_name ?? 'Kileo' }}</div>
                <div class="user-mini-sub">Cardiology · Aga Khan</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn" title="Log out">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </button>
        </form>
    </div>

</aside>
