<x-layout :title="__('messages.servicios.edit_title', ['nombre' => $servicio['nombre']])" area="admin">
    <x-page-header
        :title="__('messages.servicios.edit_title', ['nombre' => $servicio['nombre']])"
        :subtitle="__('messages.servicios.edit_subtitle')"
    >
        <a
            href="{{ route('admin.servicios.index') }}"
            class="inline-flex items-center rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
        >
            ← {{ __('messages.buttons.back_list') }}
        </a>
    </x-page-header>

    <div class="mb-5 rounded-md border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs text-neutral-700">
        {{ __('messages.servicios.soft_delete_note') }}
    </div>

    <section aria-labelledby="servicio-form-heading" class="max-w-2xl rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
        <div class="mb-4 flex items-center justify-between gap-2">
            <h2 id="servicio-form-heading" class="text-base font-semibold text-neutral-900">
                #{{ $servicio['id'] }} · {{ $servicio['nombre'] }}
            </h2>
            <x-status-badge :value="$servicio['sexo_aplicable']" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="servicioNombre" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.nombre') }}
                </label>
                <input
                    id="servicioNombre"
                    type="text"
                    disabled
                    value="{{ $servicio['nombre'] }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
            </div>

            <div>
                <label for="servicioSexo" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.sexo_aplicable') }}
                </label>
                <select
                    id="servicioSexo"
                    disabled
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
                    <option value="mujer" @selected($servicio['sexo_aplicable'] === 'mujer')>{{ __('messages.estados.mujer') }}</option>
                    <option value="hombre" @selected($servicio['sexo_aplicable'] === 'hombre')>{{ __('messages.estados.hombre') }}</option>
                    <option value="ambos" @selected($servicio['sexo_aplicable'] === 'ambos')>{{ __('messages.estados.ambos') }}</option>
                </select>
            </div>

            <div>
                <label for="servicioDuracion" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.duracion_minutos') }}
                </label>
                <input
                    id="servicioDuracion"
                    type="number"
                    disabled
                    value="{{ $servicio['duracion_minutos'] }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
            </div>

            <div>
                <label for="servicioPrecio" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.precio') }} ({{ $moneda }})
                </label>
                <input
                    id="servicioPrecio"
                    type="number"
                    step="0.01"
                    disabled
                    value="{{ number_format((float) $servicio['precio'], 2, '.', '') }}"
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >
                <p class="mt-1 text-xs text-neutral-500">
                    {{ __('messages.servicios.price_currency_hint', ['moneda' => $moneda]) }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <label for="servicioDescripcion" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.descripcion') }}
                    <span class="text-xs font-normal text-neutral-500">({{ __('messages.labels.optional') }})</span>
                </label>
                <textarea
                    id="servicioDescripcion"
                    rows="3"
                    disabled
                    class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                >{{ $servicio['descripcion'] ?? '' }}</textarea>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-end gap-2 border-t border-neutral-100 pt-4">
            <a
                href="{{ route('admin.servicios.index') }}"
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
