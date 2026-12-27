@php
    use Illuminate\Support\Carbon;

    $tz = 'Europe/Madrid';
    $registro = Carbon::parse($administradora['fecha_hora_registro'], $tz);
@endphp

<x-layout :title="__('messages.mi_cuenta.title')" area="admin">
    <x-page-header
        :title="__('messages.mi_cuenta.title')"
        :subtitle="__('messages.mi_cuenta.subtitle')"
    />

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        {{-- Datos personales editables (FR-019) --}}
        <section aria-labelledby="perfil-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5 lg:col-span-2">
            <h2 id="perfil-heading" class="mb-4 text-base font-semibold text-neutral-900">
                {{ __('messages.mi_cuenta.section_profile') }}
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="adminNombre" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.nombre') }}
                    </label>
                    <input
                        id="adminNombre"
                        type="text"
                        disabled
                        value="{{ $administradora['nombre'] }}"
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>

                <div>
                    <label for="adminTelefono" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.telefono') }}
                    </label>
                    <input
                        id="adminTelefono"
                        type="tel"
                        disabled
                        value="{{ $administradora['telefono'] ?? '' }}"
                        placeholder="{{ __('messages.labels.no_value') }}"
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>

                <div>
                    <label for="adminSexo" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.sexo') }}
                    </label>
                    <select
                        id="adminSexo"
                        disabled
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                        <option value="mujer" @selected($administradora['sexo'] === 'mujer')>{{ __('messages.estados.mujer') }}</option>
                        <option value="hombre" @selected($administradora['sexo'] === 'hombre')>{{ __('messages.estados.hombre') }}</option>
                    </select>
                </div>

                <div>
                    <label for="adminEmail" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.email') }}
                        <span class="text-xs font-normal text-neutral-500">({{ __('messages.labels.readonly') }})</span>
                    </label>
                    <input
                        id="adminEmail"
                        type="email"
                        readonly
                        disabled
                        value="{{ $administradora['email'] }}"
                        class="w-full rounded-md border border-neutral-200 bg-neutral-100 text-sm text-neutral-700"
                    >
                    <p class="mt-1 text-xs text-neutral-500">{{ __('messages.mi_cuenta.email_readonly_hint') }}</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="adminNotas" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.notas') }}
                    </label>
                    <textarea
                        id="adminNotas"
                        rows="3"
                        disabled
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >{{ $administradora['notas'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="mt-5 flex justify-end border-t border-neutral-100 pt-4">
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

        {{-- Metadatos de solo lectura --}}
        <section aria-labelledby="cuenta-readonly-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
            <h2 id="cuenta-readonly-heading" class="mb-4 text-base font-semibold text-neutral-900">
                {{ __('messages.mi_cuenta.section_readonly') }}
            </h2>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.id') }}</dt>
                    <dd class="mt-0.5 font-medium text-neutral-900">#{{ $administradora['id'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.rol') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ __('messages.estados.'.$administradora['rol']) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.estado') }}</dt>
                    <dd class="mt-1"><x-status-badge :value="$administradora['estado']" /></dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.fecha_hora_registro') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ $registro->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>

            <p class="mt-5 rounded border border-neutral-200 bg-neutral-50 px-3 py-2 text-xs text-neutral-600">
                {{ __('messages.mi_cuenta.no_delete_notice') }}
            </p>
        </section>

        {{-- Bloque de cambio de contraseña (FR-019) --}}
        <section aria-labelledby="password-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5 lg:col-span-2">
            <h2 id="password-heading" class="mb-1 text-base font-semibold text-neutral-900">
                {{ __('messages.mi_cuenta.section_password') }}
            </h2>
            <p class="mb-4 text-xs text-neutral-500">{{ __('messages.labels.password_min_hint') }}</p>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="adminPasswordCurrent" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.password_current') }}
                    </label>
                    <input
                        id="adminPasswordCurrent"
                        type="password"
                        disabled
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>
                <div>
                    <label for="adminPasswordNew" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.password_new') }}
                    </label>
                    <input
                        id="adminPasswordNew"
                        type="password"
                        disabled
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>
                <div>
                    <label for="adminPasswordConfirm" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.password_confirm') }}
                    </label>
                    <input
                        id="adminPasswordConfirm"
                        type="password"
                        disabled
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-900"
                    >
                </div>
            </div>

            <div class="mt-5 flex justify-end border-t border-neutral-100 pt-4">
                <button
                    type="button"
                    disabled
                    title="{{ __('messages.buttons.mock_disabled_hint') }}"
                    class="cursor-not-allowed rounded-md border border-neutral-300 bg-neutral-100 px-4 py-2 text-sm font-medium text-neutral-500"
                >
                    {{ __('messages.buttons.change_password') }}
                </button>
            </div>
        </section>
    </div>
</x-layout>
