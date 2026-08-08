<aside class="sidebar">

    <div class="sidebar-top">

        <a href="{{ route('patient.dashboard') }}" class="sidebar-logo">
            <span class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            </span>
            <span class="logo-text">AfyaConnect</span>
        </a>

        <div class="sidebar-section-label">{{ __('messages.patient') }}</div>

        @php
        $navItems = [
            ['patient.dashboard',              '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',                                  __('messages.home')],
            ['patient.nearby',                 '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',                                                                                                                                          __('messages.nearby')],
            ['patient.appointments',           '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',                                                                 __('messages.appointments')],
            ['patient.service-requests.index', '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',                                                                        __('messages.services')],
            ['patient.lab-bookings.index',     '<path d="M6 2v6l-2 4v6h16v-6l-2-4V2"/><line x1="6" y1="2" x2="18" y2="2"/><line x1="9" y1="12" x2="15" y2="12"/>',                                                                                                                __('messages.lab_bookings')],
            ['patient.medicine-requests.index','<path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>',                      __('messages.medicines')],
            ['patient.addresses.index',        '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',                                                                                                                              __('messages.addresses')],
            ['patient.records',                '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/>',                                           __('messages.records')],
            ['patient.nurse',                  '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',                                                                        'Nurse request'],
            ['patient.wallet',                 '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>',                                                                                                                   'Wallet'],
            ['patient.ask',                    '<path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>',                                                                                                                                        'Ask privately'],
            ['patient.profile',                '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',                                                                                                                                               __('messages.profile')],
        ];
        @endphp

        <ul class="nav-list">
            @foreach ($navItems as [$routeName, $iconPath, $label])
                <li>
                    <a href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                       class="nav-item {{ request()->routeIs($routeName . '*') ? 'active' : '' }}">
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
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->first_name ?? 'A', 0, 1)) }}</div>
            @endif
            <div class="user-mini-text">
                <div class="user-mini-name">{{ auth()->user()->first_name ?? 'Patient' }} {{ auth()->user()->last_name ?? '' }}</div>
                <div class="user-mini-sub">{{ __('messages.patient') }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn" title="{{ __('messages.logout') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </button>
        </form>
    </div>

</aside>
