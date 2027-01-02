@php
    $authUser = auth()->user();
    $userInitial = $authUser ? mb_strtoupper(mb_substr($authUser->name, 0, 1)) : '';
@endphp

<header class="border-b border-neutral-200 bg-white">
    <div class="mx-auto flex w-full {{ $isAdmin ? 'max-w-7xl' : 'max-w-5xl' }} items-center justify-between gap-3 px-4 py-3 sm:px-6">
        <div class="flex min-w-0 items-center gap-3">
            @if ($isAdmin)
                <button
                    type="button"
                    id="adminSidebarToggle"
                    aria-label="{{ __('messages.a11y.toggle_sidebar') }}"
                    aria-expanded="false"
                    aria-controls="adminSidebar"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-neutral-300 bg-white text-neutral-700 hover:bg-neutral-100 md:hidden"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            @endif

            <a href="{{ $isAdmin ? route('admin.citas.index') : route('home') }}" class="truncate text-lg font-bold tracking-tight text-neutral-900">
                {{ config('app.name') }}
                <span class="hidden text-sm font-normal text-neutral-500 sm:inline">· {{ __('messages.app.salon_name') }}</span>
            </a>
        </div>

        @if ($isAdmin && $authUser)
            <div class="relative shrink-0">
                <button
                    type="button"
                    id="userMenuToggle"
                    aria-label="{{ __('messages.a11y.user_menu') }}"
                    aria-expanded="false"
                    aria-controls="userMenuDropdown"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-md border border-neutral-300 bg-white px-2.5 py-1.5 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
                >
                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-neutral-900 text-xs font-semibold text-white" aria-hidden="true">{{ $userInitial }}</span>
                    <span class="hidden sm:inline">{{ __('messages.estados.admin') }}</span>
                    <svg class="h-4 w-4 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div
                    id="userMenuDropdown"
                    class="absolute right-0 z-30 mt-2 hidden w-48 rounded-md border border-neutral-200 bg-white py-1 shadow-sm"
                >
                    <a
                        href="{{ route('admin.mi-cuenta.show') }}"
                        class="block px-4 py-2 text-sm text-neutral-800 hover:bg-neutral-100"
                        @if (request()->routeIs('admin.mi-cuenta.*')) aria-current="page" @endif
                    >
                        {{ __('messages.nav.mi_cuenta') }}
                    </a>
                    <a
                        href="{{ route('home') }}"
                        class="block px-4 py-2 text-sm text-neutral-800 hover:bg-neutral-100"
                    >
                        {{ __('messages.nav.home') }}
                    </a>
                    <div class="my-1 border-t border-neutral-200"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="block w-full cursor-pointer px-4 py-2 text-left text-sm text-neutral-800 hover:bg-neutral-100"
                        >
                            {{ __('messages.nav.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        @elseif ($authUser)
            <div class="relative shrink-0">
                <button
                    type="button"
                    id="userMenuToggle"
                    aria-label="{{ __('messages.a11y.user_menu') }}"
                    aria-expanded="false"
                    aria-controls="userMenuDropdown"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-md border border-neutral-300 bg-white px-2.5 py-1.5 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
                >
                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-neutral-900 text-xs font-semibold text-white" aria-hidden="true">{{ $userInitial }}</span>
                    <svg class="h-4 w-4 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div
                    id="userMenuDropdown"
                    class="absolute right-0 z-30 mt-2 hidden w-48 rounded-md border border-neutral-200 bg-white py-1 shadow-sm"
                >
                    @if ($authUser->rol === 'admin')
                        <a
                            href="{{ route('admin.citas.index') }}"
                            class="block px-4 py-2 text-sm text-neutral-800 hover:bg-neutral-100"
                        >
                            {{ __('messages.nav.admin_panel') }}
                        </a>
                        <div class="my-1 border-t border-neutral-200"></div>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="block w-full cursor-pointer px-4 py-2 text-left text-sm text-neutral-800 hover:bg-neutral-100"
                        >
                            {{ __('messages.nav.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        @elseif (! request()->routeIs('login'))
            <nav aria-label="{{ __('messages.nav.main') }}" class="flex shrink-0 items-center">
                <a
                    href="{{ route('login') }}"
                    class="rounded-md border border-neutral-300 bg-white px-2.5 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100 sm:text-sm"
                >
                    {{ __('messages.nav.login') }}
                </a>
            </nav>
        @endif
    </div>
</header>
