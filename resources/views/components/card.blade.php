@props(['header' => null, 'headerAction' => null, 'footer' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl shadow-sm border border-gray-100 p-6']) }}>
    @if ($header)
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2">
                <div class="w-1 h-5 rounded-full bg-gradient-to-b from-[#7793b2] to-[#5a7a9a]"></div>
                <h3 class="text-base font-semibold text-gray-900">{{ $header }}</h3>
            </div>
            @if ($headerAction)
                <div>{{ $headerAction }}</div>
            @endif
        </div>
    @endif

    {{ $slot }}

    @if ($footer)
        <div class="mt-5 pt-4 border-t border-gray-100">
            {{ $footer }}
        </div>
    @endif
</div>
