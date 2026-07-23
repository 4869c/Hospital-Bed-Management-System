@props(['title' => 'Chart', 'action' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm border border-gray-100 p-6']) }}>
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-base font-semibold text-gray-900">{{ $title }}</h3>
        @if ($action)
            <div>{{ $action }}</div>
        @endif
    </div>
    <div>
        {{ $slot }}
    </div>
</div>
