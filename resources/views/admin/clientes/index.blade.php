@php
    $clientesLista = array_values($clientes);
    usort(
        $clientesLista,
        static fn (array $a, array $b): int => strcmp($a['nombre'], $b['nombre'])
    );
@endphp

<x-layout :title="__('messages.clientes.title')" area="admin">
    <x-page-header :title="__('messages.clientes.title')" :subtitle="__('messages.clientes.subtitle')">
        <button
            type="button"
            disabled
            title="{{ __('messages.buttons.mock_disabled_hint') }}"
            class="cursor-not-allowed rounded-md border border-neutral-300 bg-neutral-100 px-3 py-2 text-sm font-medium text-neutral-500"
        >
            + {{ __('messages.buttons.new_cliente') }}
        </button>
    </x-page-header>

    {{-- Filtros en navegador (FR-011) --}}
    <div class="mb-4 grid grid-cols-1 gap-3 rounded-md border border-neutral-200 bg-white p-3 sm:grid-cols-3 sm:items-end">
        <div class="sm:col-span-2">
            <label for="clientesSearch" class="mb-1 block text-xs font-medium text-neutral-700">
                {{ __('messages.labels.search') }}
            </label>
            <input
                id="clientesSearch"
                type="search"
                placeholder="{{ __('messages.clientes.search_placeholder') }}"
                class="w-full rounded-md border border-neutral-300 bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-neutral-700 focus:outline-none"
            >
        </div>

        <div>
            <label for="clientesEstadoFilter" class="mb-1 block text-xs font-medium text-neutral-700">
                {{ __('messages.clientes.filter_estado') }}
            </label>
            <select
                id="clientesEstadoFilter"
                class="w-full rounded-md border border-neutral-300 bg-white text-sm text-neutral-900 focus:border-neutral-700 focus:outline-none"
            >
                <option value="">{{ __('messages.labels.filter_all') }}</option>
                <option value="activo">{{ __('messages.estados.activo') }}</option>
                <option value="pendiente_activacion">{{ __('messages.estados.pendiente_activacion') }}</option>
                <option value="sin_acceso">{{ __('messages.estados.sin_acceso') }}</option>
            </select>
        </div>
    </div>

    <p
        class="mb-2 text-xs text-neutral-500"
        id="clientesCount"
        data-singular="{{ __('messages.clientes.count_one') }}"
        data-plural="{{ __('messages.clientes.count_many') }}"
    >
        {{ trans_choice('messages.clientes.count', count($clientesLista), ['count' => count($clientesLista)]) }}
    </p>

    @if (count($clientesLista) > 0)
        <div class="overflow-x-auto rounded-md border border-neutral-200 bg-white">
            <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
                <thead class="bg-neutral-50 text-xs font-semibold tracking-wide text-neutral-600 uppercase">
                    <tr>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.id') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.nombre') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.email') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.telefono') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.sexo') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('messages.labels.estado') }}</th>
                        <th scope="col" class="px-4 py-3 text-right">{{ __('messages.labels.acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100" id="clientesTableBody">
                    @foreach ($clientesLista as $cliente)
                        <tr
                            data-cliente-row
                            data-estado="{{ $cliente['estado'] }}"
                            data-search="{{ mb_strtolower($cliente['id'].' '.$cliente['nombre'].' '.($cliente['email'] ?? '').' '.($cliente['telefono'] ?? '')) }}"
                            class="hover:bg-neutral-50"
                        >
                            <td class="whitespace-nowrap px-4 py-3 text-neutral-500">#{{ $cliente['id'] }}</td>
                            <td class="px-4 py-3 font-medium text-neutral-900">{{ $cliente['nombre'] }}</td>
                            <td class="px-4 py-3 break-all text-neutral-700">{{ $cliente['email'] ?? __('messages.labels.no_value') }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-neutral-700">{{ $cliente['telefono'] ?? __('messages.labels.no_value') }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-neutral-700">{{ __('messages.estados.'.$cliente['sexo']) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <x-status-badge :value="$cliente['estado']" />
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <a
                                    href="{{ route('admin.clientes.edit', $cliente['id']) }}"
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

        <div id="clientesEmptyFiltered" class="mt-3 hidden">
            <x-empty-state :message="__('messages.empty.clientes_filtrados')" />
        </div>
    @else
        <x-empty-state :message="__('messages.empty.clientes')" />
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('clientesSearch');
                const estadoFilter = document.getElementById('clientesEstadoFilter');
                const rows = document.querySelectorAll('[data-cliente-row]');
                const empty = document.getElementById('clientesEmptyFiltered');
                const countEl = document.getElementById('clientesCount');

                if (!searchInput || !estadoFilter || !empty) {
                    return;
                }

                function applyFilters() {
                    const q = searchInput.value.trim().toLowerCase();
                    const estado = estadoFilter.value;
                    let visible = 0;

                    rows.forEach(function (row) {
                        const matchQ = q === '' || (row.dataset.search || '').includes(q);
                        const matchEstado = estado === '' || row.dataset.estado === estado;
                        const show = matchQ && matchEstado;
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
                estadoFilter.addEventListener('change', applyFilters);
            });
        </script>
    @endpush
</x-layout>
