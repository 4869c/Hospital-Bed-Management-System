{{--
    components/chart-card.blade.php
    A simple card intended to host a chart (Canvas/Chart.js or plain SVG bar
    list). The chart itself is rendered by the consumer via the `chart` slot,
    so no external charting dependency is hard-coded.

    Props:
      - $title (string)        Card header
      - $icon  (Bi icon class) Header icon
    Slots:
      - chart       chart body
      - legend      small legend row placed under the chart
--}}
@props(['title' => null, 'icon' => null])

<div class="hb-card h-100">
    <div class="hb-card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            @if ($icon)<i class="bi {{ $icon }} text-brand"></i>@endif
            <span>{{ $title }}</span>
        </div>
    </div>

    <div class="hb-card-body">
        @isset($chart){{ $chart }}@endisset
        @isset($legend)
            <div class="d-flex flex-wrap gap-3 mt-3">
                {{ $legend }}
            </div>
        @endisset
    </div>
</div>
