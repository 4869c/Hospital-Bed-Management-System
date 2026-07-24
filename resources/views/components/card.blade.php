{{--
    components/card.blade.php
    Reusable FilamentPHP-style card wrapper.

    Props:
      - $title       (string, optional)             Header label
      - $icon        (Bootstrap-Icon class, optional) Header icon
    Named slots:
      - actions      Right-aligned header actions
      - header       Full custom header (overrides title/icon/actions)
      - footer       Card footer
    Default slot:     Card body
--}}
@props(['title' => null, 'icon' => null])

<div class="hb-card h-100">
    @isset($header)
        <div class="hb-card-header">{{ $header }}</div>
    @else
        @if ($title || $icon || isset($actions))
            <div class="hb-card-header d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    @if ($icon)
                        <i class="bi {{ $icon }} text-brand"></i>
                    @endif
                    <span>{{ $title }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    {{ $actions ?? '' }}
                </div>
            </div>
        @endif
    @endisset

    <div class="hb-card-body">
        {{ $slot }}
    </div>

    @isset($footer)
        <div style="padding:0 1.25rem 1.25rem">{{ $footer }}</div>
    @endisset
</div>
