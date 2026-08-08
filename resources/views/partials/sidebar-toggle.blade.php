<style>
    .sidebar { transition: transform 250ms ease, box-shadow 250ms ease !important; }
    .main-area { transition: margin-left 250ms ease, width 250ms ease !important; }
    body.sidebar-collapsed .sidebar { transform: translateX(-100%); }
    body.sidebar-collapsed .main-area { margin-left: 0 !important; width: 100%; }
    .sidebar-toggle-btn {
        width: 38px; height: 38px; flex: 0 0 38px; display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid var(--border, #e5e7eb); border-radius: 10px; background: #fff; color: #374151;
        cursor: pointer; box-shadow: 0 1px 3px rgba(15,23,42,.08); transition: background 200ms, color 200ms, transform 200ms;
    }
    .sidebar-toggle-btn:hover { background: var(--green-soft, #f0fdf4); color: var(--green, #16a34a); }
    .sidebar-toggle-btn:active { transform: scale(.96); }
    .sidebar-toggle-btn svg { width: 19px; height: 19px; stroke: currentColor; }
    html[data-theme="dark"] .sidebar-toggle-btn { background:#111827; color:#e5e7eb; border-color:#334155; }
    @media (max-width: 880px) {
        .sidebar { display: flex !important; transform: translateX(-100%); box-shadow: 12px 0 30px rgba(15,23,42,.18); }
        body:not(.sidebar-collapsed) .sidebar { transform: translateX(0); }
        .main-area { margin-left: 0 !important; width: 100%; }
        .sidebar-toggle-btn { position: fixed; top: 12px; left: 12px; z-index: 50; transition: left 250ms ease, background 200ms, color 200ms, transform 200ms; }
        body:not(.sidebar-collapsed) .sidebar-toggle-btn { left: 230px; }
        .topbar { min-height: 64px; padding-left: 62px !important; }
    }
</style>
<script>
(() => {
    const storageKey = 'afyaconnect.sidebar.collapsed';
    const sidebar = document.querySelector('.sidebar');
    const topbar = document.querySelector('.topbar');
    if (!sidebar || !topbar || document.querySelector('.sidebar-toggle-btn')) return;

    let collapsed = localStorage.getItem(storageKey) === 'true';
    if (matchMedia('(max-width: 880px)').matches && localStorage.getItem(storageKey) === null) collapsed = true;
    document.body.classList.toggle('sidebar-collapsed', collapsed);

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'sidebar-toggle-btn';
    button.setAttribute('aria-label', collapsed ? 'Show sidebar' : 'Hide sidebar');
    button.setAttribute('aria-expanded', String(!collapsed));
    const updateButton = () => {
        button.setAttribute('aria-label', collapsed ? 'Show sidebar' : 'Hide sidebar');
        button.setAttribute('aria-expanded', String(!collapsed));
        button.title = collapsed ? 'Show sidebar' : 'Hide sidebar';
        button.innerHTML = collapsed
            ? '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>'
            : '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
    };
    updateButton();
    topbar.prepend(button);

    button.addEventListener('click', () => {
        collapsed = !document.body.classList.contains('sidebar-collapsed');
        document.body.classList.toggle('sidebar-collapsed', collapsed);
        localStorage.setItem(storageKey, String(collapsed));
        updateButton();
    });
})();
</script>
