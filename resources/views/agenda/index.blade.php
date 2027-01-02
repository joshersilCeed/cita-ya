@php
    use Illuminate\Support\Carbon;

    $tz = 'Europe/Madrid';
    $ahora = Carbon::now($tz);
    $diasMap = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
    $inicioSemana = $inicioSemana ?? $ahora->copy()->startOfWeek(Carbon::MONDAY);
    $finSemana = $inicioSemana->copy()->endOfWeek(Carbon::SUNDAY);

    $citasVigentes = collect();
    $mostrarPrecio = false;
    $monedaConfig = 'EUR';
    $simboloMoneda = static fn (string $codigo): string => $codigo === 'USD' ? '$' : '€';
    $horariosPorDia = array_fill_keys($diasMap, []);
    $fechaLimite = $fechaLimite ?? $ahora->copy()->endOfDay();
    $serviciosLista = $servicios;

    if ($cliente !== null) {
        $mostrarPrecio = (bool) ($configuracion['mostrar_precio'] ?? false);
        $monedaConfig = (string) ($configuracion['moneda'] ?? 'EUR');

        // Filtrar únicamente citas activas vigentes (fecha_hora_fin > ahora) y ordenarlas cronológicamente
        $citasVigentes = $citasActivasUsuario
            ->filter(static fn ($cita): bool => $cita->fecha_hora_fin->copy()->shiftTimezone($tz)->gt($ahora))
            ->sortBy(static fn ($cita): string => $cita->fecha_hora_inicio->format('Y-m-d H:i:s'))
            ->values();

        // Datos de la semana visible para la rama sin citas activas (FR-029)
        foreach ($horarios as $tramo) {
            if (array_key_exists($tramo->dia_semana, $horariosPorDia)) {
                $horariosPorDia[$tramo->dia_semana][] = $tramo;
            }
        }
    }
@endphp

<x-layout :title="__('messages.agenda.title')" area="public">
    <x-page-header
        :title="__('messages.agenda.title')"
        :subtitle="$cliente !== null ? __('messages.agenda.greeting', ['nombre' => $cliente['name']]) : __('messages.agenda.subtitle')"
    />

    @if ($cliente === null)
        {{-- Rama 1.1: visitante no autenticado → agenda vacía con aviso para iniciar sesión --}}
        <section aria-labelledby="guest-login-heading" class="relative">
            <div aria-hidden="true" class="pointer-events-none grid grid-cols-1 gap-3 opacity-40 select-none sm:grid-cols-2 lg:grid-cols-7">
                @foreach ($diasMap as $indice => $claveDia)
                    @php
                        $diaFecha = $inicioSemana->copy()->addDays($indice);
                    @endphp
                    <div class="flex min-h-40 flex-col rounded-md border border-neutral-200 bg-white p-3">
                        <div class="border-b border-neutral-100 pb-2">
                            <p class="text-sm font-semibold text-neutral-900">{{ __('messages.dias.'.$claveDia) }}</p>
                            <p class="text-xs text-neutral-500">{{ $diaFecha->format('d/m') }}</p>
                        </div>
                        <div class="mt-3 flex flex-col gap-2">
                            <div class="h-8 rounded border border-neutral-200 bg-neutral-100"></div>
                            <div class="h-8 rounded border border-neutral-200 bg-neutral-100"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="absolute inset-0 flex items-center justify-center p-4">
                <div class="flex w-full max-w-md flex-col items-center gap-4 rounded-md border border-neutral-300 bg-white p-6 text-center shadow-sm">
                    <div class="flex flex-col gap-1.5">
                        <h2 id="guest-login-heading" class="text-lg font-semibold text-neutral-900">
                            {{ __('messages.agenda.guest_title') }}
                        </h2>
                        <p class="text-sm text-neutral-600">
                            {{ __('messages.agenda.guest_subtitle') }}
                        </p>
                    </div>

                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-md bg-neutral-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:ring-offset-2"
                    >
                        {{ __('messages.nav.login') }}
                    </a>

                    <p class="text-xs text-neutral-500">
                        {{ __('messages.auth.privacy_notice') }}
                        <a
                            href="{{ route('privacidad') }}"
                            class="font-medium text-neutral-800 underline hover:text-neutral-600"
                        >
                            {{ __('messages.auth.privacy_link') }}</a>.
                    </p>
                </div>
            </div>
        </section>
    @elseif ($citasVigentes->isNotEmpty())
        {{-- Rama FR-030: clienta con una o varias citas activas vigentes --}}
        <section aria-labelledby="citas-activas-heading" class="space-y-4">
            <div class="rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 id="citas-activas-heading" class="text-lg font-semibold text-neutral-900">
                            {{ __('messages.agenda.active_title') }}
                        </h2>
                        <p class="mt-1 text-sm text-neutral-600">
                            {{ __('messages.agenda.active_subtitle') }}
                        </p>
                    </div>
                    <x-status-badge
                        value="activa"
                        :label="trans_choice('messages.agenda.active_count', $citasVigentes->count(), ['count' => $citasVigentes->count()])"
                    />
                </div>
            </div>

            <div class="space-y-4">
                @foreach ($citasVigentes as $cita)
                    @php
                        $inicio = $cita->fecha_hora_inicio->copy()->shiftTimezone($tz);
                        $fin = $cita->fecha_hora_fin->copy()->shiftTimezone($tz);
                        $minutosHastaInicio = (int) $ahora->diffInMinutes($inicio, false);
                        $yaIniciada = $inicio->lte($ahora);
                        $margenCancelacion = (int) $configuracion['minutos_antelacion_cancelacion'];
                        $cancelable = ! $yaIniciada && ($margenCancelacion === 0 || $minutosHastaInicio >= $margenCancelacion);
                        $monedaCita = (string) ($cita->moneda ?? $monedaConfig);
                        $duracionTotal = (int) $cita->servicios->sum('duracion_minutos');
                    @endphp

                    <article class="rounded-md border border-neutral-200 bg-white p-4 shadow-xs sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-semibold text-neutral-900">
                                        {{ $inicio->format('d/m/Y') }} · {{ $inicio->format('H:i') }} – {{ $fin->format('H:i') }}
                                    </h3>
                                    <x-status-badge value="activa" />
                                </div>
                                <p class="text-sm text-neutral-600">
                                    {{ __('messages.labels.duracion_total') }}:
                                    {{ __('messages.labels.minutes_abbr', ['min' => $duracionTotal]) }}
                                </p>
                            </div>

                            @if ($mostrarPrecio)
                                <div class="text-left sm:text-right">
                                    <p class="text-xs text-neutral-500">{{ __('messages.labels.precio_total') }}</p>
                                    <p class="text-lg font-bold text-neutral-900">
                                        {{ number_format((float) $cita->precio_total, 2, ',', '.') }} {{ $simboloMoneda($monedaCita) }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 border-t border-neutral-100 pt-3">
                            <p class="text-xs font-medium tracking-wide text-neutral-500 uppercase">
                                {{ __('messages.labels.servicios') }}
                            </p>
                            <ul class="mt-2 space-y-1">
                                @foreach ($cita->servicios as $servicio)
                                    <li class="flex items-center justify-between gap-2 text-sm text-neutral-800">
                                        <span>{{ $servicio->nombre }}</span>
                                        <span class="shrink-0 text-xs text-neutral-500">
                                            {{ __('messages.labels.minutes_abbr', ['min' => $servicio->duracion_minutos]) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-4 flex flex-col gap-3 border-t border-neutral-100 pt-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-neutral-600">
                                @if ($yaIniciada)
                                    {{ __('messages.agenda.cancel_started') }}
                                @elseif ($cancelable)
                                    {{ __('messages.agenda.cancel_within_limit', ['min' => $margenCancelacion]) }}
                                @else
                                    {{ __('messages.agenda.cancel_outside_limit', ['min' => $margenCancelacion]) }}
                                @endif
                            </p>

                            <button
                                type="button"
                                disabled
                                title="{{ __('messages.buttons.mock_disabled_hint') }}"
                                class="inline-flex shrink-0 cursor-not-allowed items-center justify-center rounded-md border border-neutral-300 bg-neutral-100 px-3 py-2 text-sm font-medium text-neutral-500"
                            >
                                {{ __('messages.buttons.cancel_cita') }}
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @else
        {{-- Rama FR-029 / FR-030: clienta sin citas activas vigentes → agenda semanal + selector de servicios --}}
        <section aria-labelledby="agenda-semanal-heading" class="space-y-4">
            <div class="flex flex-col gap-3 rounded-md border border-neutral-200 bg-white p-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="agenda-semanal-heading" class="text-lg font-semibold text-neutral-900">
                        {{ __('messages.agenda.week_title') }}
                    </h2>
                    <p class="text-sm font-medium text-neutral-800">
                        {{ __('messages.citas.week_range', ['inicio' => $inicioSemana->format('d/m/Y'), 'fin' => $finSemana->format('d/m/Y')]) }}
                    </p>
                    <p class="text-xs text-neutral-600">
                        {{ __('messages.agenda.week_subtitle', ['days' => $configuracion['dias_max_antelacion_reserva'], 'min' => $configuracion['minutos_antelacion_reserva']]) }}
                    </p>
                </div>

                <nav aria-label="{{ __('messages.a11y.week_navigation') }}" class="flex flex-wrap items-center gap-2">
                    @if ($puedeRetroceder)
                        <a
                            href="{{ route('home', ['semana' => $inicioSemana->copy()->subWeek()->format('Y-m-d')]) }}"
                            class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
                        >
                            ← {{ __('messages.buttons.prev_week') }}
                        </a>
                    @else
                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-md border border-neutral-200 bg-neutral-100 px-3 py-1.5 text-xs font-medium text-neutral-400"
                        >
                            ← {{ __('messages.buttons.prev_week') }}
                        </button>
                    @endif

                    <a
                        href="{{ route('home') }}"
                        class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
                    >
                        {{ __('messages.buttons.current_week') }}
                    </a>

                    @if ($puedeAvanzar)
                        <a
                            href="{{ route('home', ['semana' => $inicioSemana->copy()->addWeek()->format('Y-m-d')]) }}"
                            class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
                        >
                            {{ __('messages.buttons.next_week') }} →
                        </a>
                    @else
                        <button
                            type="button"
                            disabled
                            class="cursor-not-allowed rounded-md border border-neutral-200 bg-neutral-100 px-3 py-1.5 text-xs font-medium text-neutral-400"
                        >
                            {{ __('messages.buttons.next_week') }} →
                        </button>
                    @endif
                </nav>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-7">
                @foreach ($diasMap as $indice => $claveDia)
                    @php
                        $diaFecha = $inicioSemana->copy()->addDays($indice);
                        $fechaIso = $diaFecha->format('Y-m-d');
                        $tramosDia = $horariosPorDia[$claveDia] ?? [];
                        $esPasado = $diaFecha->copy()->endOfDay()->lt($ahora);
                        $fueraHorizonte = $diaFecha->copy()->startOfDay()->gt($fechaLimite);
                        $excepcionesDia = $excepciones->filter(
                            static fn ($exc): bool => $exc->fecha_hora_inicio->format('Y-m-d') <= $fechaIso
                                && $exc->fecha_hora_fin->format('Y-m-d') >= $fechaIso
                        );
                        $ocupadosDia = $tramosOcupados->filter(
                            static fn ($tramo): bool => $tramo->fecha_hora_inicio->format('Y-m-d') === $fechaIso
                        );
                    @endphp

                    <div class="flex flex-col rounded-md border border-neutral-200 bg-white p-3 {{ ($esPasado || $fueraHorizonte) ? 'opacity-60' : '' }}">
                        <div class="border-b border-neutral-100 pb-2">
                            <p class="text-sm font-semibold text-neutral-900">{{ __('messages.dias.'.$claveDia) }}</p>
                            <p class="text-xs text-neutral-500">{{ $diaFecha->format('d/m') }}</p>
                        </div>

                        <div class="mt-2 space-y-2 text-xs">
                            @forelse ($tramosDia as $tramo)
                                <div class="rounded border border-neutral-200 bg-neutral-50 px-2 py-1.5 text-neutral-800">
                                    <p class="font-medium">
                                        {{ substr($tramo->hora_inicio, 0, 5) }} – {{ substr($tramo->hora_fin, 0, 5) }}
                                    </p>
                                    <p class="text-neutral-500">{{ __('messages.agenda.free_slot') }}</p>
                                </div>
                            @empty
                                <p class="py-1 text-neutral-500">{{ __('messages.agenda.closed') }}</p>
                            @endforelse

                            @foreach ($excepcionesDia as $exc)
                                <div class="rounded border border-neutral-300 bg-neutral-100 px-2 py-1 text-neutral-700">
                                    <x-status-badge :value="$exc->tipo" class="mb-1" />
                                    <p>{{ $exc->fecha_hora_inicio->format('H:i') }} – {{ $exc->fecha_hora_fin->format('H:i') }}</p>
                                </div>
                            @endforeach

                            @foreach ($ocupadosDia as $ocupado)
                                <div class="rounded border border-neutral-400 bg-neutral-200 px-2 py-1 text-neutral-800">
                                    <p class="font-medium">{{ __('messages.agenda.occupied') }}</p>
                                    <p>{{ $ocupado->fecha_hora_inicio->format('H:i') }} – {{ $ocupado->fecha_hora_fin->format('H:i') }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Buscador / selector de servicios debajo de la agenda --}}
        <section aria-labelledby="selector-servicios-heading" class="mt-8 rounded-md border border-neutral-200 bg-white p-4 sm:p-5">
            <div class="mb-4 space-y-1">
                <h2 id="selector-servicios-heading" class="text-lg font-semibold text-neutral-900">
                    {{ __('messages.agenda.services_title') }}
                </h2>
                <p class="text-sm text-neutral-600">{{ __('messages.agenda.services_subtitle') }}</p>
                <p class="text-xs text-neutral-500">
                    @if ($mostrarPrecio)
                        {{ __('messages.agenda.price_approx_note', ['moneda' => $monedaConfig]) }}
                    @else
                        {{ __('messages.agenda.prices_hidden_note') }}
                    @endif
                </p>
            </div>

            <div class="mb-4">
                <label for="agendaServiceSearch" class="mb-1 block text-sm font-medium text-neutral-800">
                    {{ __('messages.labels.search') }}
                </label>
                <input
                    id="agendaServiceSearch"
                    type="search"
                    placeholder="{{ __('messages.agenda.services_search_placeholder') }}"
                    class="w-full rounded-md border border-neutral-300 bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-neutral-700 focus:outline-none"
                >
            </div>

            <div id="agendaServicesList" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @forelse ($serviciosLista as $servicio)
                    <div
                        data-service-card
                        data-search="{{ mb_strtolower($servicio->nombre.' '.($servicio->descripcion ?? '')) }}"
                        class="flex flex-col justify-between gap-2 rounded-md border border-neutral-200 bg-neutral-50 p-3"
                    >
                        <div>
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <h3 class="text-sm font-semibold text-neutral-900">{{ $servicio->nombre }}</h3>
                                <span class="text-xs font-medium text-neutral-600">
                                    {{ __('messages.labels.minutes_abbr', ['min' => $servicio->duracion_minutos]) }}
                                </span>
                            </div>
                            @if (! empty($servicio->descripcion))
                                <p class="mt-1 text-xs text-neutral-600">{{ $servicio->descripcion }}</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            @if ($mostrarPrecio)
                                <span class="text-sm font-semibold text-neutral-900">
                                    {{ number_format((float) $servicio->precio, 2, ',', '.') }} {{ $simboloMoneda($monedaConfig) }}
                                </span>
                            @else
                                <span></span>
                            @endif

                            <button
                                type="button"
                                disabled
                                title="{{ __('messages.buttons.mock_disabled_hint') }}"
                                class="cursor-not-allowed rounded border border-neutral-300 bg-white px-2.5 py-1 text-xs font-medium text-neutral-500"
                            >
                                {{ __('messages.buttons.select_service') }}
                            </button>
                        </div>
                    </div>
                @empty
                    <x-empty-state :message="__('messages.empty.servicios')" class="sm:col-span-2" />
                @endforelse
            </div>

            <div id="agendaServicesEmpty" class="mt-3 hidden">
                <x-empty-state :message="__('messages.empty.servicios_filtrados')" />
            </div>
        </section>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const input = document.getElementById('agendaServiceSearch');
                    const cards = document.querySelectorAll('[data-service-card]');
                    const empty = document.getElementById('agendaServicesEmpty');

                    if (!input || !empty) {
                        return;
                    }

                    input.addEventListener('input', function () {
                        const query = input.value.trim().toLowerCase();
                        let visible = 0;

                        cards.forEach(function (card) {
                            const match = query === '' || (card.dataset.search || '').includes(query);
                            card.classList.toggle('hidden', !match);
                            if (match) {
                                visible++;
                            }
                        });

                        empty.classList.toggle('hidden', visible > 0 || cards.length === 0);
                    });
                });
            </script>
        @endpush
    @endif
</x-layout>
