{{-- Topbar: language switch + notifications --}}

<style>
.lang-toggle { display:flex; gap:4px; align-items:center; }
.lang-toggle a {
    display:inline-flex; align-items:center; padding:5px 13px;
    border-radius:8px; font-size:13px; font-weight:600;
    text-decoration:none; border:1.5px solid transparent;
    transition:background .15s, color .15s;
}
.lang-toggle a.on  { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
.lang-toggle a.off { background:transparent; color:#9ca3af; }
.lang-toggle a.off:hover { background:#f3f4f6; color:#374151; }
</style>

<div class="topbar">

    <div></div>

    <div class="topbar-right">

        <div class="lang-toggle">
            <a href="{{ route('language.switch', 'en') }}"
               class="{{ app()->getLocale() === 'en' ? 'on' : 'off' }}">EN</a>
            <a href="{{ route('language.switch', 'sw') }}"
               class="{{ app()->getLocale() === 'sw' ? 'on' : 'off' }}">SW</a>
        </div>

        <button class="bell-btn" title="Notifications" onclick="toggleNotifications()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            @if(($unreadNotifications ?? 0) > 0)
                <span class="bell-dot"></span>
            @endif
        </button>

    </div>

</div>

<div id="notification-panel"
     style="display:none; position:absolute; top:70px; right:25px; width:320px; background:white; border:1px solid #e5e7eb; border-radius:14px; padding:16px; box-shadow:0 8px 30px rgba(0,0,0,.1); z-index:1000;">

    <h4 style="margin-bottom:14px; font-size:14px; font-weight:700;">Notifications</h4>

    @forelse(($notifications ?? []) as $notification)
        <div style="font-size:14px; padding:10px 0; border-bottom:1px solid #f3f4f6;">
            <div style="font-weight:600; color:#111827;">{{ $notification['title'] ?? 'Notification' }}</div>
            <div style="color:#6b7280; margin-top:3px;">{{ $notification['message'] ?? '' }}</div>
        </div>
    @empty
        <div style="font-size:14px; color:#6b7280;">No notifications yet.</div>
    @endforelse

</div>

<script>
function toggleNotifications(){
    let p = document.getElementById('notification-panel');
    p.style.display = p.style.display === 'block' ? 'none' : 'block';
}
document.addEventListener('click', function(e){
    let p = document.getElementById('notification-panel');
    if(p && p.style.display === 'block' && !p.contains(e.target) && !e.target.closest('.bell-btn')) {
        p.style.display = 'none';
    }
});
</script>
