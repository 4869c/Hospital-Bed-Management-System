@props(['label' => '', 'value' => '', 'bgColor' => '#EBF4FA', 'icon' => null, 'change' => null, 'changeColor' => 'text-gray-500'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow duration-200']) }}>
    <div class="flex items-start justify-between">
        <div class="space-y-1.5">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $label }}</p>
            <p class="text-2xl font-bold text-gray-900">{{ $value }}</p>
        </div>
        <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0" style="background-color: {{ $bgColor }};">
            @if ($icon)
                {{ $icon }}
            @endif
        </div>
    </div>
    @if ($change)
        <div class="mt-3 flex items-center gap-1 text-xs {{ $changeColor }}">
            {{ $change }}
        </div>
    @endif
</div>
