@php
    use Illuminate\Support\Carbon;

    $tz = 'Europe/Madrid';
    $inicioInput = Carbon::parse($excepcionAgenda['fecha_hora_inicio'], $tz)->format('Y-m-d\TH:i');
    $finInput = Carbon::parse($excepcionAgenda['fecha_hora_fin'], $tz)->format('Y-m-d\TH:i');
@endphp

<x-layout :title="__('messages.excepciones.edit_title')" area="admin">
    <x-page-header
        :title="__('messages.excepciones.edit_title')"
        :subtitle="__('messages.excepciones.edit_subtitle')"
    >
        <a
            href="{{ route('admin.excepciones-agenda.index') }}"
            class="inline-flex items-center rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
        >
            ← {{ __('messages.buttons.back_list') }}
        </a>
    </x-page-header>

    <div class="mb-5 rounded-md border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs text-neutral-700">
        {{ __('messages.excepciones.protection_note') }}
    </div>

    <section aria-labelledby="excepcion-form-heading" class="max-w-2xl rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
        <div class="mb-4 flex items-center justify-between gap-2">
            <h2 id="excepcion-form-heading" class="text-base font-semibold text-neutral-900">
                #{{ $excepcionAgenda['id'] }}
            </h2>
            <x-status-badge :value="$excepcionAgenda['tipo']" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="excepcionInicio" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.fecha_hora_inicio') }}
                </label>
                <input
                    id="excepcionInicio"
                    type="datetime-local"
                    disabled
                    value="{{ $inicioInput }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
            </div>

            <div>
                <label for="excepcionFin" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.fecha_hora_fin') }}
                </label>
                <input
                    id="excepcionFin"
                    type="datetime-local"
                    disabled
                    value="{{ $finInput }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
            </div>

            <div>
                <label for="excepcionTipo" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.tipo') }}
                </label>
                <select
                    id="excepcionTipo"
                    disabled
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
                    <option value="apertura" @selected($excepcionAgenda['tipo'] === 'apertura')>{{ __('messages.estados.apertura') }}</option>
                    <option value="cierre" @selected($excepcionAgenda['tipo'] === 'cierre')>{{ __('messages.estados.cierre') }}</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="excepcionMotivo" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.motivo') }}
                    <span class="text-xs font-normal text-neutral-500">({{ __('messages.labels.optional') }})</span>
                </label>
                <input
                    id="excepcionMotivo"
                    type="text"
                    disabled
                    value="{{ $excepcionAgenda['motivo'] ?? '' }}"
                    placeholder="{{ __('messages.excepciones.no_motivo') }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-end gap-2 border-t border-neutral-100 pt-4">
            <a
                href="{{ route('admin.excepciones-agenda.index') }}"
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
