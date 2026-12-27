@php
    use Illuminate\Support\Carbon;

    $tz = 'Europe/Madrid';
    $ahora = Carbon::now($tz);
    $inicio = Carbon::parse($cita['fecha_hora_inicio'], $tz);
    $fin = Carbon::parse($cita['fecha_hora_fin'], $tz);
    $creacion = Carbon::parse($cita['fecha_hora_creacion'], $tz);
    $puedeAnular = $cita['estado'] === 'activa' && $inicio->gt($ahora);
    $simboloMoneda = static fn (string $codigo): string => $codigo === 'USD' ? '$' : '€';
@endphp

<x-layout :title="__('messages.citas.show_title', ['id' => $cita['id']])" area="admin">
    <x-page-header
        :title="__('messages.citas.show_title', ['id' => $cita['id']])"
        :subtitle="__('messages.citas.show_subtitle')"
    >
        <a
            href="{{ route('admin.citas.index', ['semana' => $inicio->format('Y-m-d')]) }}"
            class="inline-flex items-center rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100"
        >
            ← {{ __('messages.buttons.back_citas') }}
        </a>
    </x-page-header>

    <div class="mb-5 rounded-md border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm text-neutral-700">
        {{ __('messages.citas.immutability_note') }}
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        {{-- Resumen de la reserva --}}
        <section aria-labelledby="resumen-reserva-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 id="resumen-reserva-heading" class="text-base font-semibold text-neutral-900">
                    {{ __('messages.citas.section_summary') }}
                </h2>
                <div class="flex flex-wrap items-center gap-1.5">
                    <x-status-badge :value="$cita['estado']" />
                    @if ($cita['estado'] === 'activa' && $fin->lte($ahora))
                        <x-status-badge value="finalizada" />
                    @endif
                </div>
            </div>

            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.fecha_hora_inicio') }}</dt>
                    <dd class="mt-0.5 font-medium text-neutral-900">{{ $inicio->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.fecha_hora_fin') }}</dt>
                    <dd class="mt-0.5 font-medium text-neutral-900">{{ $fin->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.duracion_total') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ __('messages.labels.minutes_abbr', ['min' => $cita['duracion_total']]) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.precio_total') }}</dt>
                    <dd class="mt-0.5 font-semibold text-neutral-900">
                        {{ number_format((float) $cita['precio_total'], 2, ',', '.') }} {{ $simboloMoneda((string) $cita['moneda']) }}
                        <span class="text-xs font-normal text-neutral-500">({{ $cita['moneda'] }})</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.creada_por') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ __('messages.estados.'.$cita['creada_por']) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.fecha_hora_creacion') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ $creacion->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </section>

        {{-- Datos del cliente --}}
        <section aria-labelledby="datos-cliente-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 id="datos-cliente-heading" class="text-base font-semibold text-neutral-900">
                    {{ __('messages.citas.section_client') }}
                </h2>
                @if ($cita['cliente']['sin_cuenta'])
                    <x-status-badge value="sin_cuenta" />
                @endif
            </div>

            @if ($cita['cliente']['sin_cuenta'])
                <p class="mb-3 rounded border border-neutral-200 bg-neutral-50 px-3 py-2 text-xs text-neutral-600">
                    {{ __('messages.citas.guest_client_note') }}
                </p>
            @endif

            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.nombre') }}</dt>
                    <dd class="mt-0.5 font-medium text-neutral-900">{{ $cita['cliente']['nombre'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.sexo') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">
                        {{ $cita['cliente']['sexo'] ? __('messages.estados.'.$cita['cliente']['sexo']) : __('messages.labels.no_value') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.email') }}</dt>
                    <dd class="mt-0.5 break-all text-neutral-900">{{ $cita['cliente']['email'] ?? __('messages.labels.no_value') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.telefono') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ $cita['cliente']['telefono'] ?? __('messages.labels.no_value') }}</dd>
                </div>
            </dl>

            @if (! $cita['cliente']['sin_cuenta'] && $cita['cliente']['id'] !== null)
                <div class="mt-4 border-t border-neutral-100 pt-3">
                    <a
                        href="{{ route('admin.clientes.edit', $cita['cliente']['id']) }}"
                        class="text-xs font-medium text-neutral-800 underline underline-offset-2 hover:text-neutral-950"
                    >
                        {{ __('messages.buttons.edit') }} {{ mb_strtolower(__('messages.labels.cliente')) }}
                    </a>
                </div>
            @endif
        </section>

        {{-- Servicios incluidos --}}
        <section aria-labelledby="servicios-incluidos-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
            <h2 id="servicios-incluidos-heading" class="mb-4 text-base font-semibold text-neutral-900">
                {{ __('messages.citas.section_services') }}
            </h2>

            @forelse ($cita['servicios'] as $servicio)
                <div class="flex flex-col gap-1 border-b border-neutral-100 py-2.5 last:border-b-0">
                    <div class="flex items-start justify-between gap-2 text-sm">
                        <span class="font-medium text-neutral-900">{{ $servicio['nombre_mostrar'] }}</span>
                        <span class="shrink-0 text-xs text-neutral-600">
                            {{ __('messages.labels.minutes_abbr', ['min' => $servicio['duracion_minutos']]) }}
                        </span>
                    </div>
                    @if ($servicio['eliminado'])
                        <p class="text-xs text-neutral-500">{{ __('messages.citas.deleted_service_hint') }}</p>
                    @endif
                </div>
            @empty
                <x-empty-state :message="__('messages.empty.servicios')" />
            @endforelse
        </section>

        {{-- Notas privadas (boceto editable, FR-036) --}}
        <section aria-labelledby="notas-cita-heading" class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
            <h2 id="notas-cita-heading" class="mb-4 text-base font-semibold text-neutral-900">
                {{ __('messages.citas.section_notes') }}
            </h2>

            <div class="space-y-3">
                <div>
                    <label for="citaNotas" class="mb-1 block text-sm font-medium text-neutral-800">
                        {{ __('messages.labels.notas_cita') }}
                    </label>
                    <textarea
                        id="citaNotas"
                        rows="4"
                        disabled
                        placeholder="{{ __('messages.citas.no_notes') }}"
                        class="w-full rounded-md border border-neutral-300 bg-neutral-50 text-sm text-neutral-800"
                    >{{ $cita['notas'] ?? '' }}</textarea>
                </div>
            </div>
        </section>
    </div>

    {{-- Información de cancelación si la cita está cancelada --}}
    @if ($cita['estado'] === 'cancelada')
        <section aria-labelledby="cancelacion-heading" class="mt-5 rounded-md border border-neutral-300 bg-neutral-50 p-4 sm:p-5">
            <h2 id="cancelacion-heading" class="mb-3 text-base font-semibold text-neutral-900">
                {{ __('messages.citas.section_cancellation') }}
            </h2>

            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-3">
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.cancelada_por') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">
                        {{ $cita['cancelada_por'] ? __('messages.estados.'.$cita['cancelada_por']) : __('messages.labels.no_value') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.fecha_hora_cancelacion') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">
                        {{ $cita['fecha_hora_cancelacion'] ? Carbon::parse($cita['fecha_hora_cancelacion'], $tz)->format('d/m/Y H:i') : __('messages.labels.no_value') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-neutral-500">{{ __('messages.labels.motivo_cancelacion') }}</dt>
                    <dd class="mt-0.5 text-neutral-900">{{ $cita['motivo_cancelacion'] ?: __('messages.citas.sin_motivo') }}</dd>
                </div>
            </dl>
        </section>
    @endif

    {{-- Acciones inferiores --}}
    <div class="mt-6 flex flex-col gap-3 border-t border-neutral-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-neutral-500">
            @if (! $puedeAnular && $cita['estado'] === 'activa')
                {{ __('messages.citas.cancel_only_before_start') }}
            @endif
        </p>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.citas.index', ['semana' => $inicio->format('Y-m-d')]) }}"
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
            @if ($puedeAnular)
                <button
                    type="button"
                    disabled
                    title="{{ __('messages.buttons.mock_disabled_hint') }}"
                    class="cursor-not-allowed rounded-md border border-neutral-400 bg-neutral-200 px-4 py-2 text-sm font-medium text-neutral-700"
                >
                    {{ __('messages.buttons.cancel_cita') }}
                </button>
            @endif
        </div>
    </div>
</x-layout>
