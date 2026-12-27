@php
    $serviciosLista = array_values($servicios);
    usort(
        $serviciosLista,
        static fn (array $a, array $b): int => strcmp($a['nombre'], $b['nombre'])
    );
    $simboloMoneda = static fn (string $codigo): string => $codigo === 'USD' ? '$' : '€';
@endphp

<x-layout :title="__('messages.servicios.title')" area="admin">
    <x-page-header
        :title="__('messages.servicios.title')"
        :subtitle="__('messages.servicios.subtitle', ['moneda' => $moneda])"
    >
        <button
            type="button"
            disabled
            title="{{ __('messages.buttons.mock_disabled_hint') }}"
            class="cursor-not-allowed rounded-md border border-neutral-300 bg-neutral-100 px-3 py-2 text-sm font-medium text-neutral-500"
        >
            + {{ __('messages.buttons.new_servicio') }}
        </button>
    </x-page-header>

    {{-- Filtros en navegador (FR-026) --}}
    <div class="mb-4 grid grid-cols-1 gap-3 rounded-md border border-neutral-200 bg-white p-3 sm:grid-cols-3 sm:items-end">
        <div class="sm:col-span-2">
            <label for="serviciosSearch" class="mb-1 block text-xs font-medium text-neutral-700">
                {{ __('messages.labels.search') }}
            </label>
            <input
                id="serviciosSearch"
                type="search"
                placeholder="{{ __('messages.servicios.search_placeholder') }}"
                class="w-full rounded-md border border-neutral-300 bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-neutral-700 focus:outline-none"
            >
        </div>

        <div>
            <label for="serviciosSexoFilter" class="mb-1 block text-xs font-medium text-neutral-700">
                {{ __('messages.servicios.filter_sexo') }}
            </label>
            <select
                id="serviciosSexoFilter"
                class="w-full rounded-md border border-neutral-300 bg-white text-sm text-neutral-900 focus:border-neutral-700 focus:outline-none"
            >
                <option value="">{{ __('messages.labels.filter_all') }}</option>
                <option value="mujer">{{ __('messages.estados.mujer') }}</option>
                <option value="hombre">{{ __('messages.estados.hombre') }}</option>
                <option value="ambos">{{ __('messages.estados.ambos') }}</option>
            </select>
        </div>
    </div>

    <p
        class="mb-2 text-xs text-neutral-500"
        id="serviciosCount"
        data-singular="{{ __('messages.servicios.count_one') }}"
        data-plural="{{ __('messages.servicios.count_many') }}"
    >
        {{ trans_choice('messages.servicios.count', count($serviciosLista), ['count' => count($serviciosLista)]) }}
    </p>

    @if (count($serviciosLista) > 0)
        <div class="overflow-x-auto rounded-md border border-neutral-200 bg-white">
            <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
                <thead class="bg-neutral-50 text-xs font-semibold tracking-wide text-neutral-600 uppercase">
                    <tr>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.nombre') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.sexo_aplicable') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.duracion') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.precio') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.descripcion') }}</th>
                        <th scope="col" class="px-4 py-3 text-right">{{ __('messages.labels.acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach ($serviciosLista as $servicio)
                        <tr
                            data-servicio-row
                            data-sexo="{{ $servicio['sexo_aplicable'] }}"
                            data-search="{{ mb_strtolower($servicio['nombre'].' '.($servicio['descripcion'] ?? '')) }}"
                            class="hover:bg-neutral-50"
                        >
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-neutral-900">{{ $servicio['nombre'] }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <x-status-badge :value="$servicio['sexo_aplicable']" />
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-neutral-700">
                                {{ __('messages.labels.minutes_abbr', ['min' => $servicio['duracion_minutos']]) }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-neutral-900">
                                {{ number_format((float) $servicio['precio'], 2, ',', '.') }} {{ $simboloMoneda((string) $moneda) }}
                            </td>
                            <td class="max-w-xs px-4 py-3 text-neutral-600">
                                {{ $servicio['descripcion'] ?: __('messages.labels.no_value') }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a
                                        href="{{ route('admin.servicios.edit', $servicio['id']) }}"
                                        class="rounded-md border border-neutral-300 bg-white px-2.5 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
                                    >
                                        {{ __('messages.buttons.edit') }}
                                    </a>
                                    <button
                                        type="button"
                                        disabled
                                        title="{{ __('messages.buttons.mock_disabled_hint') }}"
                                        class="cursor-not-allowed rounded-md border border-neutral-200 bg-neutral-100 px-2.5 py-1.5 text-xs font-medium text-neutral-400"
                                    >
                                        {{ __('messages.buttons.delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="serviciosEmptyFiltered" class="mt-3 hidden">
            <x-empty-state :message="__('messages.empty.servicios_filtrados')" />
        </div>
    @else
        <x-empty-state :message="__('messages.empty.servicios')" />
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('serviciosSearch');
                const sexoFilter = document.getElementById('serviciosSexoFilter');
                const rows = document.querySelectorAll('[data-servicio-row]');
                const empty = document.getElementById('serviciosEmptyFiltered');
                const countEl = document.getElementById('serviciosCount');

                if (!searchInput || !sexoFilter || !empty) {
                    return;
                }

                function applyFilters() {
                    const q = searchInput.value.trim().toLowerCase();
                    const sexo = sexoFilter.value;
                    let visible = 0;

                    rows.forEach(function (row) {
                        const matchQ = q === '' || (row.dataset.search || '').includes(q);
                        const matchSexo = sexo === '' || row.dataset.sexo === sexo;
                        const show = matchQ && matchSexo;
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
                }

                searchInput.addEventListener('input', applyFilters);
                sexoFilter.addEventListener('change', applyFilters);
            });
        </script>
    @endpush
</x-layout>
