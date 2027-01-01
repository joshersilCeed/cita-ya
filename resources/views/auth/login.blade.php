<x-layout :title="__('messages.auth.login_title')" area="public">
    <div class="mx-auto w-full max-w-md py-6 sm:py-10">
        <section
            aria-labelledby="login-heading"
            class="flex flex-col gap-6 rounded-md border border-neutral-200 bg-white p-6 sm:p-8"
        >
            <div class="flex flex-col gap-1">
                <h1 id="login-heading" class="text-2xl font-bold tracking-tight text-neutral-900">
                    {{ __('messages.auth.login_title') }}
                </h1>
                <p class="text-sm text-neutral-600">
                    {{ __('messages.auth.login_subtitle') }}
                </p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-1">
                    <label for="email" class="text-sm font-medium text-neutral-800">
                        {{ __('messages.auth.email') }}
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 focus:border-neutral-700 focus:outline-none"
                    >
                    @error('email')
                        <p id="email-error" role="alert" class="text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label for="password" class="text-sm font-medium text-neutral-800">
                        {{ __('messages.auth.password') }}
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 focus:border-neutral-700 focus:outline-none"
                    >
                    @error('password')
                        <p id="password-error" role="alert" class="text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-neutral-700">
                    <input
                        type="checkbox"
                        name="remember"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-neutral-300 text-neutral-900 focus:ring-neutral-700"
                    >
                    <span>{{ __('messages.auth.remember') }}</span>
                </label>

                <button
                    type="submit"
                    class="w-full rounded-md bg-neutral-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:ring-offset-2"
                >
                    {{ __('messages.auth.submit') }}
                </button>
            </form>

            <p class="border-t border-neutral-100 pt-4 text-center text-xs text-neutral-600">
                {{ __('messages.auth.privacy_notice') }}
                <a
                    href="{{ route('privacidad') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="font-medium text-neutral-900 underline hover:text-neutral-700"
                >
                    {{ __('messages.auth.privacy_link') }}</a>.
            </p>
        </section>
    </div>
</x-layout>
