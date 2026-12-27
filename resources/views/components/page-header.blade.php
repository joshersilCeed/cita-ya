<div class="mb-6 flex flex-col gap-3 border-b border-neutral-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
    <div class="min-w-0">
        <h1 class="text-xl font-bold tracking-tight text-neutral-900 sm:text-2xl">{{ $title }}</h1>
        @if ($subtitle !== null && $subtitle !== '')
            <p class="mt-1 text-sm text-neutral-600">{{ $subtitle }}</p>
        @endif
    </div>

    @if (trim((string) $slot) !== '')
        <div class="flex flex-wrap items-center gap-2 sm:shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
