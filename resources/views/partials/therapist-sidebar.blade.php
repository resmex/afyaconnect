{{-- Therapist sidebar navigation --}}

<aside class="sidebar">

    <div class="sidebar-top">

        <a href="{{ route('therapist.dashboard') }}" class="sidebar-logo">
            <span class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            </span>
            <span class="logo-text">AfyaConnect</span>
        </a>

        <div class="sidebar-section-label">Therapist</div>

        @php
            $navItems = [
                ['therapist.dashboard', '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>', 'Home'],
                ['therapist.jobs',     '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>', 'Sessions'],
                ['therapist.map',      '<polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/>', 'Map'],
                ['therapist.earnings', '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>', 'Earnings'],
                ['profile.edit',       '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>', 'Profile'],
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
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->first_name ?? 'T', 0, 1)) }}</div>
            @endif
            <div class="user-mini-text">
                <div class="user-mini-name">{{ auth()->user()->first_name ?? 'Therapist' }} {{ auth()->user()->last_name ?? '' }}</div>
                <div class="user-mini-sub">Therapist · AfyaConnect</div>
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
