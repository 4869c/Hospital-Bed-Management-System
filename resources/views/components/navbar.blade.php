<header class="sticky top-0 z-30 bg-white border-b border-gray-200">
    <div class="flex items-center justify-between px-8 py-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $title ?? 'Dashboard' }}</h2>
            @isset($subtitle)
                <p class="text-sm text-gray-500">{{ $subtitle }}</p>
            @endisset
        </div>

        <div class="flex items-center gap-4">
            <div class="relative">
                <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>

            <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                <div class="w-8 h-8 rounded-full bg-[#7793b2] flex items-center justify-center text-white text-sm font-medium">
                    A
                </div>
                <span class="text-sm font-medium text-gray-700">Admin</span>
            </div>
        </div>
    </div>
</header>
