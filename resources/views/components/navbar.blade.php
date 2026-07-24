{{-- =====================================================================
    components/navbar.blade.php
    Top navigation bar: mobile sidebar toggle, page title (from $title
    variable if provided), search shortcut and date display.
===================================================================== --}}
<header class="hb-navbar">
    <div class="d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            {{-- Mobile sidebar toggle --}}
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="hbSidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <h1 class="h4 m-0 fw-bold text-brand-dark" style="font-size:1.25rem">
                @yield('navbar-title', $title ?? 'Dashboard')
            </h1>
        </div>

        <div class="d-flex align-items-center gap-3">
            {{-- Date display --}}
            <span class="text-muted d-none d-md-inline" style="font-size:.85rem">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->locale(app()->getLocale())->isoFormat('ddd, D MMM YYYY') }}
            </span>

            {{-- Search shortcut (visual only) --}}
            <div class="d-none d-lg-flex align-items-center text-muted"
                 style="border:1px solid #e6edf4;border-radius:999px;padding:.3rem .85rem;font-size:.82rem;cursor:pointer">
                <i class="bi bi-search me-2"></i>
                <span>Search</span>
                <span class="ms-3 text-muted bg-light px-1 rounded" style="font-size:.7rem">&nbsp;Ctrl K&nbsp;</span>
            </div>

            {{-- Notifications + avatar --}}
            <button class="btn btn-sm btn-light position-relative">
                <i class="bi bi-bell"></i>
            </button>
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-brand text-white d-flex align-items-center justify-content-center"
                     style="width:36px;height:36px;font-size:.85rem;font-weight:600">
                    AD
                </div>
                <div class="d-none d-md-block lh-1">
                    <div class="fw-semibold" style="font-size:.84rem">Admin</div>
                    <div class="text-muted" style="font-size:.72rem">Administrator</div>
                </div>
            </div>
        </div>
    </div>
</header>
