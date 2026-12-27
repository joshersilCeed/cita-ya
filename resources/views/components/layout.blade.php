@props([
    'title' => null,
    'area' => 'public',
])
@php
    $isAdmin = $area === 'admin';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="flex min-h-screen flex-col bg-neutral-50 font-sans text-neutral-900 antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-neutral-900 focus:px-3 focus:py-2 focus:text-sm focus:text-white">
        {{ __('messages.a11y.skip_to_content') }}
    </a>

    @include('partials.header', ['isAdmin' => $isAdmin])

    @if (session('success'))
        <div class="mx-auto mt-4 w-full max-w-7xl px-4">
            <div role="status" class="rounded-md border border-neutral-300 bg-white px-4 py-3 text-sm text-neutral-900">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($isAdmin)
        <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col md:flex-row">
            @include('partials.admin-sidebar')

            <main id="main-content" class="min-w-0 flex-1 px-4 py-6 sm:px-6">
                <div class="mb-5 rounded-md border border-neutral-200 bg-white px-3 py-2 text-xs text-neutral-600">
                    {{ __('messages.app.mock_notice') }}
                </div>
                {{ $slot }}
            </main>
        </div>
    @else
        <main id="main-content" class="mx-auto w-full max-w-5xl flex-1 px-4 py-6 sm:px-6">
            <div class="mb-5 rounded-md border border-neutral-200 bg-white px-3 py-2 text-xs text-neutral-600">
                {{ __('messages.app.mock_notice') }}
            </div>
            {{ $slot }}
        </main>
    @endif

    @include('partials.footer')

    @stack('scripts')

    @include('partials.scripts')
</body>
</html>
