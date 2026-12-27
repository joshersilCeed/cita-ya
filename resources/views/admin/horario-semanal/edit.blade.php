@php
    $horaInicio = substr($horarioSemanal['hora_inicio'], 0, 5);
    $horaFin = substr($horarioSemanal['hora_fin'], 0, 5);
    $diaLabel = __('messages.dias.'.$horarioSemanal['dia_semana']);
@endphp

<x-layout :title="__('messages.horario.edit_title')" area="admin">
    <x-page-header
        :title="__('messages.horario.edit_title')"
        :subtitle="__('messages.horario.edit_subtitle', ['dia' => $diaLabel, 'inicio' => $horaInicio, 'fin' => $horaFin])"
    >
        <a
            href="{{ route('admin.horario-semanal.index') }}"
            class="inline-flex items-center rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
        >
            ← {{ __('messages.buttons.back_list') }}
        </a>
    </x-page-header>

    <div class="mb-5 rounded-md border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs text-neutral-700">
        {{ __('messages.horario.protection_note') }}
    </div>

    <section aria-labelledby="horario-form-heading" class="max-w-2xl rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
        <h2 id="horario-form-heading" class="sr-only">{{ __('messages.horario.edit_title') }}</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="horarioDia" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.dia_semana') }}
                </label>
                <input
                    id="horarioDia"
                    type="text"
                    readonly
                    disabled
                    value="{{ $diaLabel }}"
                    class="w-full rounded-md border border-neutral-200 bg-neutral-100 text-sm text-neutral-700"
                >
            </div>

            <div>
                <label for="horarioInicio" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.hora_inicio') }}
                </label>
                <input
                    id="horarioInicio"
                    type="time"
                    disabled
                    value="{{ $horaInicio }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
            </div>

            <div>
                <label for="horarioFin" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.hora_fin') }}
                </label>
                <input
                    id="horarioFin"
                    type="time"
                    disabled
                    value="{{ $horaFin }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
            </div>
        </div>

        <p class="mt-3 text-xs text-neutral-500">{{ __('messages.horario.granularity_note') }}</p>

        <div class="mt-5 flex flex-wrap items-center justify-end gap-2 border-t border-neutral-100 pt-4">
            <a
                href="{{ route('admin.horario-semanal.index') }}"
                class="rounded-md border border-neutral-300 bg-white px-4 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
            >
                {{ __('messages.buttons.cancel') }}
            </a>
            <button
                type="button"
                disabled
                title="{{ __('messages.buttons.mock_disabled_hint') }}"
                class="cursor-not-allowed rounded-md border border-neutral-300 bg-neutral-100 px-4 py-2 text-sm font-medium text-neutral-500"
            >
                {{ __('messages.buttons.save') }}
            </button>
            <button
                type="button"
                disabled
                title="{{ __('messages.buttons.mock_disabled_hint') }}"
                class="cursor-not-allowed rounded-md border border-neutral-400 bg-neutral-200 px-4 py-2 text-sm font-medium text-neutral-700"
            >
                {{ __('messages.buttons.delete') }}
            </button>
        </div>
    </section>
</x-layout>
