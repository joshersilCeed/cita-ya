<x-layout :title="__('messages.privacidad.title')" area="public">
    <x-page-header
        :title="__('messages.privacidad.title')"
        :subtitle="__('messages.privacidad.subtitle')"
    >
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
        >
            ← {{ __('messages.buttons.back_home') }}
        </a>
    </x-page-header>

    <article class="space-y-6 rounded-md border border-neutral-200 bg-white p-5 sm:p-6">
        <p class="text-xs text-neutral-500">{{ __('messages.privacidad.updated') }}</p>

        <section class="space-y-2">
            <h2 class="text-base font-semibold text-neutral-900">{{ __('messages.privacidad.responsable_title') }}</h2>
            <p class="text-sm leading-relaxed text-neutral-700">{{ __('messages.privacidad.responsable_body') }}</p>
        </section>

        <section class="space-y-2">
            <h2 class="text-base font-semibold text-neutral-900">{{ __('messages.privacidad.finalidad_title') }}</h2>
            <p class="text-sm leading-relaxed text-neutral-700">{{ __('messages.privacidad.finalidad_body') }}</p>
        </section>

        <section class="space-y-2">
            <h2 class="text-base font-semibold text-neutral-900">{{ __('messages.privacidad.legitimacion_title') }}</h2>
            <p class="text-sm leading-relaxed text-neutral-700">{{ __('messages.privacidad.legitimacion_body') }}</p>
        </section>

        <section class="space-y-2">
            <h2 class="text-base font-semibold text-neutral-900">{{ __('messages.privacidad.conservacion_title') }}</h2>
            <p class="text-sm leading-relaxed text-neutral-700">{{ __('messages.privacidad.conservacion_body') }}</p>
        </section>

        <section class="space-y-2">
            <h2 class="text-base font-semibold text-neutral-900">{{ __('messages.privacidad.derechos_title') }}</h2>
            <p class="text-sm leading-relaxed text-neutral-700">{{ __('messages.privacidad.derechos_body') }}</p>
        </section>
    </article>
</x-layout>
