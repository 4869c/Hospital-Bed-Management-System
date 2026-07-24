{{-- =====================================================================
    components/sidebar.blade.php
    Reusable sidebar navigation. Highlights the active route based on the
    current route name. Uses Bootstrap 5 icons.
===================================================================== --}}
@php
    $navItems = [
        ['route' => 'dashboard',      'label' => 'Dashboard',    'icon' => 'bi-speedometer2'],
        ['route' => 'patients.index',  'label' => 'Patients',     'icon' => 'bi-people'],
        ['route' => 'beds.index',     'label' => 'Beds',          'icon' => 'bi-hospital'],
        ['route' => 'reservations.index','label' => 'Reservations','icon' => 'bi-calendar2-check'],
        ['route' => 'stays.index',     'label' => 'Stays',        'icon' => 'bi-house-door'],
        ['route' => 'services.index',  'label' => 'Services',     'icon' => 'bi-buildings'],
    ];
    $current = request()->route()->getName() ?? '';
@endphp

<aside class="hb-sidebar" id="hbSidebar">
    {{-- Brand box --}}
    <div class="hb-brand-box">
        <div class="hb-brand-logo"><i class="bi bi-clipboard2-pulse"></i></div>
        <div class="lh-1">
            <div class="fw-bold" style="font-size:1rem;color:var(--hb-text)">HBMS</div>
            <div class="text-muted" style="font-size:.72rem">Hospital Monitor</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav>
        <div class="nav-section">Menu</div>
        @foreach ($navItems as $item)
            @php
                $isActive = str_starts_with($current, explode('.', $item['route'])[0])
                    && ($item['route'] === 'dashboard' ? $current === 'dashboard' : true);
            @endphp
            <a href="{{ route($item['route']) }}"
               class="nav-link {{ $isActive ? 'active' : '' }}">
                <i class="bi {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- System status card --}}
    <div class="p-3 mt-3">
        <div class="hb-card bg-brand-light">
            <div class="p-3">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge rounded-pill bg-success-subtle text-success" style="font-size:.7rem">
                        <i class="bi bi-circle-fill" style="font-size:.4rem"></i> Live
                    </span>
                </div>
                <div class="text-muted" style="font-size:.78rem">
                    Real-time hospital activity tracking
                </div>
            </div>
        </div>
    </div>
</aside>
