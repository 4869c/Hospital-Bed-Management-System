{{--
    components/badge.blade.php
    Pill-shaped status badge.

    Props:
      - $status (string)  any of: available, occupied, cleaning,
                         upcoming, in_progress, completed, cancelled
      - $label  (string optional)  override the display label
      - $icon   (Bootstrap-Icon class optional)
--}}
@props(['status' => null, 'label' => null])

@php
    $labels = [
        'available'   => 'Available',
        'occupied'    => 'Occupied',
        'cleaning'    => 'Cleaning',
        'upcoming'    => 'Upcoming',
        'in_progress' => 'In progress',
        'completed'   => 'Completed',
        'cancelled'   => 'Cancelled',
    ];
    $display = $label ?? ($labels[$status] ?? ucwords(str_replace('_', ' ', (string) $status)));
@endphp

<span class="hb-badge hb-badge-{{ $status }}">
    {{ $display }}
</span>
