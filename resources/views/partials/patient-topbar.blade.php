{{-- Topbar: language switch + notifications --}}

<style>
.lang-toggle { display:inline-flex; gap:2px; align-items:center; padding:3px; background:#fff; border:1px solid #e5e7eb; border-radius:999px; box-shadow:0 1px 3px rgba(15,23,42,.08); }
.lang-toggle a {
    display:inline-flex; align-items:center; justify-content:center; min-width:35px; padding:5px 9px;
    border-radius:999px; font-size:12px; font-weight:700;
    text-decoration:none; border:1.5px solid transparent;
    transition:background .15s, color .15s;
}
.lang-toggle a.on  { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
.lang-toggle a.off { background:transparent; color:#9ca3af; }
.lang-toggle a.off:hover { background:#f3f4f6; color:#374151; }
.theme-toggle { display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid #e5e7eb;border-radius:8px;background:#fff;color:#4b5563;font:600 12px inherit;cursor:pointer; }
.theme-toggle svg { width:15px;height:15px; }
html[data-theme="dark"] .theme-toggle { background:#111827;color:#e5e7eb;border-color:#475569; }
html[data-theme="dark"] .lang-toggle a.off:hover { background:#1f2937;color:#e5e7eb; }
html[data-theme="dark"] .lang-toggle { background:#111827; border-color:#334155; }
.bell-btn { position:relative; display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; padding:6px; border:0; border-radius:9px; background:transparent; color:#4b5563; cursor:pointer; }.bell-btn:hover { background:#f3f4f6; }.bell-btn svg { width:19px; height:19px; stroke:currentColor; }.bell-dot { position:absolute; top:4px; right:5px; width:8px; height:8px; background:#dc2626; border-radius:50%; border:1.5px solid #fff; }
html[data-theme="dark"] .bell-btn { color:#e5e7eb; } html[data-theme="dark"] .bell-btn:hover { background:#1f2937; }
.notification-panel { display:none; position:fixed; top:70px; right:25px; width:min(360px,calc(100vw - 30px)); max-height:480px; overflow:auto; background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:14px; box-shadow:0 12px 36px rgba(15,23,42,.16); z-index:1000; }
.notification-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:8px; }
.notification-read-all { border:0; background:transparent; color:#16a34a; font:700 12px inherit; cursor:pointer; }
.notification-item { width:100%; display:block; border:0; border-bottom:1px solid #f3f4f6; background:#fff; padding:11px 8px; text-align:left; cursor:pointer; border-radius:8px; }
.notification-item:hover { background:#f8fafc; }.notification-item.unread { background:#f0fdf4; }.notification-item:last-child { border-bottom:0; }
.notification-title { display:flex; align-items:center; gap:7px; font-size:13px; font-weight:700; color:#111827; }.notification-dot { width:7px; height:7px; border-radius:50%; background:#16a34a; }
.notification-body { display:block; color:#6b7280; font-size:12.5px; line-height:1.45; margin-top:3px; }.notification-time { display:block; color:#9ca3af; font-size:11px; margin-top:5px; }
html[data-theme="dark"] .notification-panel,html[data-theme="dark"] .notification-item { background:#111827;color:#f8fafc;border-color:#334155; } html[data-theme="dark"] .notification-item.unread { background:#143322; } html[data-theme="dark"] .notification-title { color:#f8fafc; }
</style>

<div class="topbar">

    <div></div>

    <div class="topbar-right">

        <button type="button" class="theme-toggle" id="theme-toggle" onclick="toggleTheme()" title="Switch light or dark mode">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"/></svg>
            <span id="theme-label">Light</span>
        </button>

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
                <span class="bell-dot" id="notification-dot"></span>
            @endif
        </button>

    </div>

</div>

<div id="notification-panel" class="notification-panel">
    <div class="notification-head">
        <h4 style="font-size:14px;font-weight:700;">Notifications <span id="notification-count">{{ $unreadNotifications ?: '' }}</span></h4>
        @if($unreadNotifications > 0)<button type="button" class="notification-read-all" id="notification-read-all">Mark all read</button>@endif
    </div>

    @forelse(($notifications ?? []) as $notification)
        <button type="button" class="notification-item {{ $notification->read_at ? '' : 'unread' }}" data-read-url="{{ route('notifications.read', $notification) }}">
            <span class="notification-title">@if(!$notification->read_at)<i class="notification-dot"></i>@endif {{ $notification->title }}</span>
            <span class="notification-body">{{ $notification->body }}</span>
            <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
        </button>
    @empty
        <div style="font-size:14px; color:#6b7280;">No notifications yet.</div>
    @endforelse

</div>

<script>
function syncThemeLabel(){let dark=document.documentElement.dataset.theme==='dark';let label=document.getElementById('theme-label');if(label)label.textContent=dark?'Dark':'Light';}
function toggleTheme(){let next=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=next;localStorage.setItem('afya-theme',next);syncThemeLabel();}
syncThemeLabel();
function toggleNotifications(){
    let p = document.getElementById('notification-panel');
    p.style.display = p.style.display === 'block' ? 'none' : 'block';
}
async function markNotificationRead(item){
    if(!item.classList.contains('unread')) return;
    const token=document.querySelector('meta[name="csrf-token"]')?.content;
    const response=await fetch(item.dataset.readUrl,{method:'PATCH',headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}});
    if(response.ok){item.classList.remove('unread');item.querySelector('.notification-dot')?.remove();updateNotificationCount(-1);}
}
function updateNotificationCount(change){
    const count=document.getElementById('notification-count');let value=Math.max(0,Number(count?.textContent||0)+change);
    if(count)count.textContent=value||'';if(!value){document.getElementById('notification-dot')?.remove();document.getElementById('notification-read-all')?.remove();}
}
document.querySelectorAll('.notification-item').forEach(item=>item.addEventListener('click',()=>markNotificationRead(item)));
document.getElementById('notification-read-all')?.addEventListener('click',async()=>{
    const token=document.querySelector('meta[name="csrf-token"]')?.content;
    const response=await fetch(@json(route('notifications.read-all')),{method:'PATCH',headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}});
    if(response.ok){document.querySelectorAll('.notification-item.unread').forEach(item=>{item.classList.remove('unread');item.querySelector('.notification-dot')?.remove();});updateNotificationCount(-Number(document.getElementById('notification-count')?.textContent||0));}
});
document.addEventListener('click', function(e){
    let p = document.getElementById('notification-panel');
    if(p && p.style.display === 'block' && !p.contains(e.target) && !e.target.closest('.bell-btn')) {
        p.style.display = 'none';
    }
});
</script>
