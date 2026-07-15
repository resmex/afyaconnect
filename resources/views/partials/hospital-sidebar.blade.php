{{-- Hospital Admin sidebar navigation --}}

<aside class="sidebar">

    <div class="sidebar-top">

        <a href="{{ route('hospital.dashboard') }}" class="sidebar-logo">
            <span class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </span>
            <span class="logo-text">AfyaConnect</span>
        </a>

        <div class="sidebar-section-label">Hospital Admin</div>

        @php
            $navItems = [
                ['hospital.dashboard', '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>', 'Dashboard'],
                ['profile.edit',      '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>', 'Profile'],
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
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->first_name ?? 'H', 0, 1)) }}</div>
            @endif
            <div class="user-mini-text">
                <div class="user-mini-name">{{ auth()->user()->first_name ?? 'Admin' }} {{ auth()->user()->last_name ?? '' }}</div>
                <div class="user-mini-sub">Hospital Admin</div>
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
