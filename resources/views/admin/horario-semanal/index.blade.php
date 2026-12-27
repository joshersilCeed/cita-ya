<x-layout :title="__('messages.horario.title')" area="admin">
    <x-page-header :title="__('messages.horario.title')" :subtitle="__('messages.horario.subtitle')">
        <button
            type="button"
            disabled
            title="{{ __('messages.buttons.mock_disabled_hint') }}"
            class="cursor-not-allowed rounded-md border border-neutral-300 bg-neutral-100 px-3 py-2 text-sm font-medium text-neutral-500"
        >
            + {{ __('messages.buttons.new_horario') }}
        </button>
    </x-page-header>

    <div class="mb-5 rounded-md border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs text-neutral-700">
        {{ __('messages.horario.granularity_note') }}
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-7">
        @foreach ($horariosPorDia as $dia => $tramos)
            <section class="flex flex-col rounded-md border border-neutral-200 bg-white p-3">
                <h2 class="border-b border-neutral-100 pb-2 text-sm font-semibold text-neutral-900">
                    {{ __('messages.dias.'.$dia) }}
                </h2>

                <div class="mt-3 flex-1 space-y-2">
                    @forelse ($tramos as $tramo)
                        <a
                            href="{{ route('admin.horario-semanal.edit', $tramo['id']) }}"
                            class="block rounded-md border border-neutral-300 bg-neutral-50 px-3 py-2 text-center transition hover:border-neutral-700 hover:bg-neutral-100"
                        >
                            <span class="block text-sm font-semibold text-neutral-900">
                                {{ substr($tramo['hora_inicio'], 0, 5) }} – {{ substr($tramo['hora_fin'], 0, 5) }}
                            </span>
                            <span class="mt-0.5 block text-xs text-neutral-500">{{ __('messages.buttons.edit') }}</span>
                        </a>
                    @empty
                        <p class="rounded-md border border-dashed border-neutral-200 bg-neutral-50 px-2 py-4 text-center text-xs text-neutral-500">
                            {{ __('messages.empty.horario_dia') }}
                        </p>
                    @endforelse
                </div>

                <button
                    type="button"
                    disabled
                    title="{{ __('messages.buttons.mock_disabled_hint') }}"
                    class="mt-3 w-full cursor-not-allowed rounded border border-dashed border-neutral-300 bg-white px-2 py-1.5 text-xs font-medium text-neutral-400"
                >
                    + {{ __('messages.buttons.add_slot') }}
                </button>
            </section>
        @endforeach
    </div>
</x-layout>
