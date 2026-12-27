@php
    use Illuminate\Support\Carbon;

    $tz = 'Europe/Madrid';
    $excepcionesLista = array_values($excepciones);
@endphp

<x-layout :title="__('messages.excepciones.title')" area="admin">
    <x-page-header :title="__('messages.excepciones.title')" :subtitle="__('messages.excepciones.subtitle')">
        <button
            type="button"
            disabled
            title="{{ __('messages.buttons.mock_disabled_hint') }}"
            class="cursor-not-allowed rounded-md border border-neutral-300 bg-neutral-100 px-3 py-2 text-sm font-medium text-neutral-500"
        >
            + {{ __('messages.buttons.new_excepcion') }}
        </button>
    </x-page-header>

    <div class="mb-4 flex flex-col gap-3 rounded-md border border-neutral-200 bg-white p-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="w-full sm:max-w-xs">
            <label for="excepcionesTipoFilter" class="mb-1 block text-xs font-medium text-neutral-700">
                {{ __('messages.excepciones.filter_tipo') }}
            </label>
            <select
                id="excepcionesTipoFilter"
                class="w-full rounded-md border border-neutral-300 bg-white text-sm text-neutral-900 focus:border-neutral-700 focus:outline-none"
            >
                <option value="">{{ __('messages.labels.filter_all_f') }}</option>
                <option value="apertura">{{ __('messages.estados.apertura') }}</option>
                <option value="cierre">{{ __('messages.estados.cierre') }}</option>
            </select>
        </div>

        <p
            class="text-xs text-neutral-500"
            id="excepcionesCount"
            data-singular="{{ __('messages.excepciones.count_one') }}"
            data-plural="{{ __('messages.excepciones.count_many') }}"
        >
            {{ trans_choice('messages.excepciones.count', count($excepcionesLista), ['count' => count($excepcionesLista)]) }}
        </p>
    </div>

    @if (count($excepcionesLista) > 0)
        <div class="overflow-x-auto rounded-md border border-neutral-200 bg-white">
            <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
                <thead class="bg-neutral-50 text-xs font-semibold tracking-wide text-neutral-600 uppercase">
                    <tr>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.fecha_hora_inicio') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.fecha_hora_fin') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.tipo') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.motivo') }}</th>
                        <th scope="col" class="px-4 py-3 text-right">{{ __('messages.labels.acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach ($excepcionesLista as $excepcion)
                        <tr data-excepcion-row data-tipo="{{ $excepcion['tipo'] }}" class="hover:bg-neutral-50">
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-neutral-900">
                                {{ Carbon::parse($excepcion['fecha_hora_inicio'], $tz)->format('d/m/Y H:i') }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-neutral-700">
                                {{ Carbon::parse($excepcion['fecha_hora_fin'], $tz)->format('d/m/Y H:i') }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <x-status-badge :value="$excepcion['tipo']" />
                            </td>
                            <td class="px-4 py-3 text-neutral-700">
                                {{ $excepcion['motivo'] ?: __('messages.excepciones.no_motivo') }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <a
                                    href="{{ route('admin.excepciones-agenda.edit', $excepcion['id']) }}"
                                    class="inline-flex rounded-md border border-neutral-300 bg-white px-2.5 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
                                >
                                    {{ __('messages.buttons.edit') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="excepcionesEmptyFiltered" class="mt-3 hidden">
            <x-empty-state :message="__('messages.empty.excepciones_filtradas')" />
        </div>
    @else
        <x-empty-state :message="__('messages.empty.excepciones')" />
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const select = document.getElementById('excepcionesTipoFilter');
                const rows = document.querySelectorAll('[data-excepcion-row]');
                const empty = document.getElementById('excepcionesEmptyFiltered');
                const countEl = document.getElementById('excepcionesCount');

                if (!select || !empty) {
                    return;
                }

                select.addEventListener('change', function () {
                    const tipo = select.value;
                    let visible = 0;

                    rows.forEach(function (row) {
                        const show = tipo === '' || row.dataset.tipo === tipo;
                        row.classList.toggle('hidden', !show);
                        if (show) {
                            visible++;
                        }
                    });

                    empty.classList.toggle('hidden', visible > 0 || rows.length === 0);
                    if (countEl) {
                        const template = visible === 1 ? countEl.dataset.singular : countEl.dataset.plural;
                        countEl.textContent = (template || '').replace(':count', String(visible));
                    }
                });
            });
        </script>
    @endpush
</x-layout>
