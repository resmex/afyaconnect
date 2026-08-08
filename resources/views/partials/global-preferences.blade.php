<script>
    window.AfyaLocale = @json(app()->getLocale());
    (() => {
        const savedTheme = localStorage.getItem('afya-theme');
        document.documentElement.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';
        document.documentElement.style.colorScheme = savedTheme === 'dark' ? 'dark' : 'light';
        window.addEventListener('storage', event => {
            if (event.key !== 'afya-theme') return;
            const theme = event.newValue === 'dark' ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;
            document.documentElement.style.colorScheme = theme;
        });
    })();
</script>
<style>
    html[data-theme="dark"] {
        --bg: #0f172a;
        --text: #f8fafc;
        --muted: #94a3b8;
        --border: #334155;
        --green-soft: #123526;
        --green-border: #28643d;
        color-scheme: dark;
    }
    html[data-theme="dark"] body,
    html[data-theme="dark"] .main-area,
    html[data-theme="dark"] .page-content { background-color:#0f172a; color:#f8fafc; }
    html[data-theme="dark"] .sidebar,
    html[data-theme="dark"] .topbar,
    html[data-theme="dark"] .card,
    html[data-theme="dark"] .stat-card,
    html[data-theme="dark"] .quick-card,
    html[data-theme="dark"] .table-card,
    html[data-theme="dark"] .modal-content,
    html[data-theme="dark"] .dropdown-menu { background-color:#111827; border-color:#334155; color:#f8fafc; }
    html[data-theme="dark"] input,
    html[data-theme="dark"] select,
    html[data-theme="dark"] textarea { background-color:#0f172a; color:#f8fafc; border-color:#475569; }
    html[data-theme="dark"] th,
    html[data-theme="dark"] td,
    html[data-theme="dark"] .list-row { border-color:#334155; }
    html[data-theme="dark"] .nav-item:hover { background:#172033; }
</style>
<script src="{{ asset('js/locale-ui.js') }}" defer></script>
