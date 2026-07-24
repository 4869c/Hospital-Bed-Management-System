{{--
    components/stat-card.blade.php
    KPI stat card for the dashboard.

    Props:
      - $label   (string)   The metric label (e.g. "Occupancy Rate")
      - $value   (string)   The metric value (e.g. "85%")
      - $icon    (Bootstrap-Icon class)     Icon shown in brand circle
      - $color   (css color, optional)     Accent color overrides brand
      - $hint    (string, optional)        Secondary text below the value
      - $trend   (slot/string optional)     Trend indicator element
--}}
@props(['label' => null, 'value' => null, 'icon' => null, 'color' => null, 'hint' => null])

@php
    $accent = $color ?? 'var(--hb-brand)';
@endphp

<div class="hb-card h-100">
    <div class="hb-card-body d-flex flex-column gap-3">
        <div class="d-flex align-items-start justify-content-between">
            {{-- Label --}}
            <div class="text-muted text-uppercase" style="font-size:.72rem;font-weight:600;letter-spacing:.05em">
                {{ $label }}
            </div>
            {{-- Icon badge --}}
            <div class="d-flex align-items-center justify-content-center rounded-3"
                 style="width:42px;height:42px;background:color-mix(in srgb, {{ $accent }} 14%, white);color:{{ $accent }}">
                <i class="bi {{ $icon ?? 'bi-bar-chart' }}" style="font-size:1.15rem"></i>
            </div>
        </div>

        {{-- Value --}}
        <div>
            <div class="fw-bold lh-1" style="font-size:1.85rem;color:var(--hb-text)">
                {{ $value }}
            </div>
            @if ($hint)
                <div class="text-muted mt-1" style="font-size:.78rem">{{ $hint }}</div>
            @endif
            @isset($trend)
                <div class="mt-2">{{ $trend }}</div>
            @endisset
        </div>
    </div>
</div>
