<footer class="border-t border-neutral-200 bg-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-6 text-xs text-neutral-600 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div class="space-y-1">
            <p class="font-semibold text-neutral-900">{{ config('app.name') }} — {{ __('messages.app.salon_name') }}</p>
            <p>{{ __('messages.footer.tagline', ['salon' => __('messages.app.salon_name')]) }} {{ __('messages.footer.timezone') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
            <a
                href="{{ route('privacidad') }}"
                class="underline underline-offset-2 hover:text-neutral-900"
                @if (request()->routeIs('privacidad')) aria-current="page" @endif
            >
                {{ __('messages.nav.privacidad') }}
            </a>
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('messages.footer.rights') }}</span>
        </div>
    </div>
</footer>
