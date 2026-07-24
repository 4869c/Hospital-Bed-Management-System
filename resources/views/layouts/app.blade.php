{{-- =====================================================================
    layouts/app.blade.php
    Main application layout for the Hospital Activity Monitoring Dashboard.
    Includes: Bootstrap 5 CDN, custom medical-dashboard theme (#7793b2),
    sidebar, top navbar and footer. Content is injected via @yield('content').
===================================================================== --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hospital Activity Monitor')</title>

    {{-- Bootstrap 5 via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Medical dashboard theme overrides --}}
    <style>
        :root {
            --hb-brand:        #7793b2;
            --hb-brand-dark:   #4a6685;
            --hb-brand-light:  #f3f6fa;
            --hb-bg:           #f6f8fb;
            --hb-text:         #1f2937;
            --hb-muted:        #6b7280;
            --hb-radius:       14px;
            --hb-radius-sm:    10px;
            --hb-shadow:       0 1px 3px rgba(45, 61, 78, .08), 0 1px 2px rgba(45, 61, 78, .04);
            --hb-shadow-md:    0 4px 12px rgba(45, 61, 78, .08);
            --hb-sidebar-w:    256px;
        }

        body {
            background-color: var(--hb-bg);
            color: var(--hb-text);
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Brand helper utilities ------------------------------------------------- */
        .text-brand      { color: var(--hb-brand)        !important; }
        .text-brand-dark { color: var(--hb-brand-dark)  !important; }
        .bg-brand        { background-color: var(--hb-brand)       !important; }
        .bg-brand-light  { background-color: var(--hb-brand-light) !important; }
        .border-brand    { border-color: var(--hb-brand) !important; }

        .btn-brand {
            background-color: var(--hb-brand);
            border-color:     var(--hb-brand);
            color: #fff;
        }
        .btn-brand:hover,
        .btn-brand:focus {
            background-color: var(--hb-brand-dark);
            border-color:     var(--hb-brand-dark);
            color: #fff;
        }
        .btn-outline-brand {
            border-color: var(--hb-brand);
            color:        var(--hb-brand-dark);
        }
        .btn-outline-brand:hover { background-color: var(--hb-brand); color: #fff; }

        /* Filament-style rounded cards ------------------------------------------ */
        .hb-card {
            border: 1px solid #eaedf2;
            border-radius: var(--hb-radius);
            background: #fff;
            box-shadow: var(--hb-shadow);
        }
        .hb-card .hb-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #eef0f5;
            background: #fff;
            border-radius: var(--hb-radius) var(--hb-radius) 0 0;
            font-weight: 600;
            font-size: .95rem;
            color: var(--hb-text);
        }
        .hb-card .hb-card-body { padding: 1.25rem; }

        /* Sidebar ----------------------------------------------------------------- */
        .hb-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--hb-sidebar-w);
            background: #fff;
            border-right: 1px solid #eaedf2;
            z-index: 1045;
            overflow-y: auto;
            transition: transform .25s ease;
        }
        .hb-sidebar .hb-brand-box {
            padding: 1.4rem 1.25rem;
            display: flex; align-items: center; gap: .6rem;
            border-bottom: 1px solid #eef0f5;
        }
        .hb-sidebar .hb-brand-logo {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: var(--hb-brand);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .hb-sidebar .nav-link {
            color: var(--hb-text);
            border-radius: var(--hb-radius-sm);
            margin: .15rem .75rem;
            padding: .6rem .85rem;
            font-weight: 500;
            font-size: .92rem;
            display: flex; align-items: center; gap: .65rem;
            transition: background .15s, color .15s;
        }
        .hb-sidebar .nav-link i { font-size: 1.05rem; color: var(--hb-muted); }
        .hb-sidebar .nav-link:hover {
            background: var(--hb-brand-light);
            color: var(--hb-brand-dark);
        }
        .hb-sidebar .nav-link:hover i { color: var(--hb-brand); }
        .hb-sidebar .nav-link.active {
            background: var(--hb-brand-light);
            color: var(--hb-brand-dark);
            font-weight: 600;
        }
        .hb-sidebar .nav-link.active i { color: var(--hb-brand); }

        .hb-sidebar .nav-section {
            font-size: .72rem; text-transform: uppercase; letter-spacing: .06em;
            color: var(--hb-muted); font-weight: 600;
            padding: 1rem 1.25rem .25rem;
        }

        /* Main content offset ---------------------------------------------------- */
        .hb-main { margin-left: var(--hb-sidebar-w); min-height: 100vh; }
        .hb-content { padding: 1.5rem 1.75rem; }

        /* Navbar ------------------------------------------------------------------ */
        .hb-navbar {
            background: #fff;
            border-bottom: 1px solid #eaedf2;
            padding: .75rem 1.75rem;
            position: sticky; top: 0; z-index: 1030;
        }

        .hb-footer {
            border-top: 1px solid #eaedf2;
            background: #fff;
            padding: .9rem 1.75rem;
            font-size: .82rem; color: var(--hb-muted);
        }

        /* Table polish ----------------------------------------------------------- */
        .hb-table {
            --bs-table-bg: transparent;
            margin: 0;
            color: var(--hb-text);
        }
        .hb-table thead th {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--hb-muted);
            font-weight: 600;
            border-bottom: 1px solid #eef0f5;
            background: #fbfcfe;
            padding: .75rem 1rem;
        }
        .hb-table tbody td {
            padding: .85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f3f7;
        }
        .hb-table tbody tr:last-child td { border-bottom: 0; }
        .hb-table tbody tr:hover { background: #fbfcfe; }

        /* Badges ----------------------------------------------------------------- */
        .hb-badge {
            font-size: .72rem; font-weight: 600;
            padding: .3rem .65rem; border-radius: 999px;
        }
        .hb-badge-available  { background: #dcfce7; color: #166534; }
        .hb-badge-occupied   { background: #fee2e2; color: #991b1b; }
        .hb-badge-cleaning   { background: #ffedd5; color: #9a3412; }
        .hb-badge-upcoming   { background: #dbeafe; color: #1e40af; }
        .hb-badge-in-progress{ background: #fef9c3; color: #854d0e; }
        .hb-badge-completed  { background: #dcfce7; color: #166534; }
        .hb-badge-cancelled  { background: #fee2e2; color: #991b1b; }

        /* Bed grid cards --------------------------------------------------------- */
        .hb-bed {
            border-radius: var(--hb-radius);
            padding: 1rem;
            color: #fff;
            box-shadow: var(--hb-shadow);
            transition: transform .15s ease, box-shadow .15s ease;
            cursor: default;
        }
        .hb-bed:hover { transform: translateY(-2px); box-shadow: var(--hb-shadow-md); }
        .hb-bed-available { background: linear-gradient(135deg, #22c55e, #16a34a); }
        .hb-bed-occupied  { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .hb-bed-cleaning  { background: linear-gradient(135deg, #f59e0b, #d97706); }

        /* Progress bar ----------------------------------------------------------- */
        .hb-progress {
            height: 8px; border-radius: 999px; background: #eef0f5; overflow: hidden;
        }
        .hb-progress-bar { height: 100%; background: var(--hb-brand); border-radius: 999px; }

        /* Timeline --------------------------------------------------------------- */
        .hb-timeline { position: relative; padding-left: 2rem; }
        .hb-timeline::before {
            content: ''; position: absolute; left: .55rem; top: 0; bottom: 0;
            width: 2px; background: #e6edf4;
        }
        .hb-timeline-item { position: relative; padding-bottom: 1.5rem; }
        .hb-timeline-item::before {
            content: ''; position: absolute; left: -1.55rem; top: .15rem;
            width: 14px; height: 14px; border-radius: 50%;
            background: var(--hb-brand); border: 3px solid #fff;
            box-shadow: 0 0 0 2px var(--hb-brand);
        }
        .hb-timeline-item:last-child { padding-bottom: 0; }

        /* Mobile sidebar --------------------------------------------------------- */
        .hb-overlay {
            display: none; position: fixed; inset: 0; background: rgba(20,30,45,.45);
            z-index: 1040;
        }
        @media (max-width: 991.98px) {
            .hb-sidebar { transform: translateX(-100%); }
            .hb-sidebar.show { transform: translateX(0); }
            .hb-main { margin-left: 0; }
            .hb-overlay.show { display: block; }
        }
    </style>
</head>
<body>

    {{-- ============================= Sidebar ============================= --}}
    @include('components.sidebar')

    {{-- Mobile backdrop --}}
    <div class="hb-overlay" id="hbOverlay" onclick="document.getElementById('hbSidebar').classList.remove('show');this.classList.remove('show');"></div>

    <div class="hb-main">

        {{-- ============================= Navbar ============================= --}}
        @include('components.navbar')

        {{-- ============================= Page content ============================= --}}
        <main class="hb-content">
            @yield('content')
        </main>
    </div>

    {{-- Bootstrap JS bundle via CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        {{-- Sidebar toggle for mobile --}}
        document.getElementById('hbSidebarToggle')?.addEventListener('click', function () {
            document.getElementById('hbSidebar').classList.add('show');
            document.getElementById('hbOverlay').classList.add('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
