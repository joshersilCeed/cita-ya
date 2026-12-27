@php
    use Illuminate\Support\Carbon;

    $tz = 'Europe/Madrid';
    $registro = Carbon::parse($cliente['fecha_hora_registro'], $tz);
    $consentimiento = $cliente['fecha_hora_consentimiento']
        ? Carbon::parse($cliente['fecha_hora_consentimiento'], $tz)->format('d/m/Y H:i')
        : __('messages.labels.no_value');
@endphp

<x-layout :title="__('messages.clientes.edit_title', ['nombre' => $cliente['nombre']])" area="admin">
    <x-page-header
        :title="__('messages.clientes.edit_title', ['nombre' => $cliente['nombre']])"
        :subtitle="__('messages.clientes.edit_subtitle')"
    >
        <a
            href="{{ route('admin.clientes.index') }}"
            class="inline-flex items-center rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
        >
            ← {{ __('messages.buttons.back_list') }}
        </a>
    </x-page-header>

    <div class="mb-5 space-y-2">
        <div class="rounded-md border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs text-neutral-700">
            {{ __('messages.clientes.privacy_notice') }}
        </div>

        @if (empty($cliente['email']))
            <div class="rounded-md border border-neutral-300 bg-white px-4 py-3 text-xs text-neutral-800">
                {{ __('messages.clientes.no_email_notice') }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        {{-- Datos básicos editables (FR-012) --}}
        <section aria-labelledby="cliente-editable-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5 lg:col-span-2">
            <h2 id="cliente-editable-heading" class="mb-4 text-base font-semibold text-neutral-900">
                {{ __('messages.clientes.section_editable') }}
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="clienteNombre" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.nombre') }}
                    </label>
                    <input
                        id="clienteNombre"
                        type="text"
                        disabled
                        value="{{ $cliente['nombre'] }}"
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>

                <div>
                    <label for="clienteSexo" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.sexo') }}
                    </label>
                    <select
                        id="clienteSexo"
                        disabled
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                        <option value="mujer" @selected($cliente['sexo'] === 'mujer')>{{ __('messages.estados.mujer') }}</option>
                        <option value="hombre" @selected($cliente['sexo'] === 'hombre')>{{ __('messages.estados.hombre') }}</option>
                    </select>
                </div>

                <div>
                    <label for="clienteEmail" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.email') }}
                        <span class="text-xs font-normal text-neutral-500">({{ __('messages.labels.optional') }})</span>
                    </label>
                    <input
                        id="clienteEmail"
                        type="email"
                        disabled
                        value="{{ $cliente['email'] ?? '' }}"
                        placeholder="{{ __('messages.labels.no_value') }}"
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>

                <div>
                    <label for="clienteTelefono" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.telefono') }}
                        <span class="text-xs font-normal text-neutral-500">({{ __('messages.labels.optional') }})</span>
                    </label>
                    <input
                        id="clienteTelefono"
                        type="tel"
                        disabled
                        value="{{ $cliente['telefono'] ?? '' }}"
                        placeholder="{{ __('messages.labels.no_value') }}"
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="clienteNotas" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.notas') }}
                    </label>
                    <textarea
                        id="clienteNotas"
                        rows="4"
                        disabled
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >{{ $cliente['notas'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-end gap-2 border-t border-neutral-100 pt-4">
                <a
                    href="{{ route('admin.clientes.index') }}"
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
            </div>
        </section>

        {{-- Metadatos solo lectura --}}
        <section aria-labelledby="cliente-meta-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
            <h2 id="cliente-meta-heading" class="mb-4 text-base font-semibold text-neutral-900">
                {{ __('messages.clientes.section_metadata') }}
            </h2>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.id') }}</dt>
                    <dd class="mt-0.5 font-medium text-neutral-900">#{{ $cliente['id'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.rol') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ __('messages.estados.'.$cliente['rol']) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.estado') }}</dt>
                    <dd class="mt-1"><x-status-badge :value="$cliente['estado']" /></dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.fecha_hora_registro') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ $registro->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.fecha_hora_consentimiento') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ $consentimiento }}</dd>
                </div>
            </dl>
        </section>
    </div>
</x-layout>
