@php
    use Illuminate\Support\Carbon;

    $tz = 'Europe/Madrid';
    $ahora = Carbon::now($tz);
    $semanaParam = request()->query('semana');
    try {
        $baseDate = is_string($semanaParam) && $semanaParam !== ''
            ? Carbon::parse($semanaParam, $tz)
            : Carbon::now($tz);
    } catch (\Throwable) {
        $baseDate = Carbon::now($tz);
    }

    $inicioSemana = $baseDate->copy()->startOfWeek(Carbon::MONDAY);
    $finSemana = $inicioSemana->copy()->endOfWeek(Carbon::SUNDAY);
    $semanaAnterior = $inicioSemana->copy()->subWeek()->format('Y-m-d');
    $semanaSiguiente = $inicioSemana->copy()->addWeek()->format('Y-m-d');

    $diasMap = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
    $horariosPorDia = array_fill_keys($diasMap, []);
    foreach ($horarios as $tramo) {
        if (array_key_exists($tramo->dia_semana, $horariosPorDia)) {
            $horariosPorDia[$tramo->dia_semana][] = $tramo;
        }
    }

    $inicioSemanaIso = $inicioSemana->format('Y-m-d');
    $finSemanaIso = $finSemana->format('Y-m-d');
    $citasSemana = $citas
        ->filter(
            static fn ($cita): bool => $cita->fecha_hora_inicio->format('Y-m-d') >= $inicioSemanaIso
                && $cita->fecha_hora_inicio->format('Y-m-d') <= $finSemanaIso
        )
        ->sortBy(static fn ($cita): string => $cita->fecha_hora_inicio->format('Y-m-d H:i:s'))
        ->values();

    $simboloMoneda = static fn (string $codigo): string => $codigo === 'USD' ? '$' : '€';
@endphp

<x-layout :title="__('messages.citas.title')" area="admin">
    <x-page-header :title="__('messages.citas.title')" :subtitle="__('messages.citas.subtitle')">
        <button
            type="button"
            disabled
            title="{{ __('messages.buttons.mock_disabled_hint') }}"
            class="cursor-not-allowed rounded-md border border-neutral-300 bg-neutral-100 px-3 py-2 text-sm font-medium text-neutral-500"
        >
            + {{ __('messages.buttons.new_cita') }}
        </button>
    </x-page-header>

    {{-- Navegación semanal sin restricciones (FR-035) --}}
    <div class="mb-4 flex flex-col gap-3 rounded-md border border-neutral-200 bg-white p-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm font-semibold text-neutral-900">
            {{ __('messages.citas.week_range', ['inicio' => $inicioSemana->format('d/m/Y'), 'fin' => $finSemana->format('d/m/Y')]) }}
        </p>

        <nav aria-label="{{ __('messages.a11y.week_navigation') }}" class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.citas.index', ['semana' => $semanaAnterior]) }}"
                class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
            >
                ← {{ __('messages.buttons.prev_week') }}
            </a>
            <a
                href="{{ route('admin.citas.index') }}"
                class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
            >
                {{ __('messages.buttons.current_week') }}
            </a>
            <a
                href="{{ route('admin.citas.index', ['semana' => $semanaSiguiente]) }}"
                class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
            >
                {{ __('messages.buttons.next_week') }} →
            </a>
        </nav>
    </div>

    {{-- Leyenda neutra --}}
    <div class="mb-4 flex flex-wrap items-center gap-3 text-xs text-neutral-600">
        <span class="inline-flex items-center gap-1.5">
            <span class="h-3 w-3 rounded border border-neutral-300 bg-neutral-50" aria-hidden="true"></span>
            {{ __('messages.citas.legend_available') }}
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-3 w-3 rounded border border-neutral-800 bg-neutral-900" aria-hidden="true"></span>
            {{ __('messages.citas.legend_appointment') }}
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-3 w-3 rounded border border-neutral-300 bg-neutral-100" aria-hidden="true"></span>
            {{ __('messages.citas.legend_past_appointment') }}
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-3 w-3 rounded border border-neutral-400 bg-neutral-200" aria-hidden="true"></span>
            {{ __('messages.citas.legend_closing') }}
        </span>
    </div>

    {{-- Parrilla semanal --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-7">
        @foreach ($diasMap as $indice => $claveDia)
            @php
                $diaFecha = $inicioSemana->copy()->addDays($indice);
                $fechaIso = $diaFecha->format('Y-m-d');
                $tramosDia = $horariosPorDia[$claveDia] ?? [];
                $excepcionesDia = $excepciones->filter(
                    static fn ($exc): bool => $exc->fecha_hora_inicio->format('Y-m-d') <= $fechaIso
                        && $exc->fecha_hora_fin->format('Y-m-d') >= $fechaIso
                );
                $citasDia = $citasSemana->filter(
                    static fn ($cita): bool => $cita->fecha_hora_inicio->format('Y-m-d') === $fechaIso
                );
            @endphp

            <section class="flex flex-col rounded-md border border-neutral-200 bg-white p-3">
                <div class="border-b border-neutral-100 pb-2">
                    <h2 class="text-sm font-semibold text-neutral-900">{{ __('messages.dias.'.$claveDia) }}</h2>
                    <p class="text-xs text-neutral-500">{{ $diaFecha->format('d/m') }}</p>
                </div>

                <div class="mt-2 space-y-2 text-xs">
                    @foreach ($tramosDia as $tramo)
                        <div class="rounded border border-neutral-200 bg-neutral-50 px-2 py-1 text-neutral-600">
                            {{ substr($tramo->hora_inicio, 0, 5) }} – {{ substr($tramo->hora_fin, 0, 5) }}
                        </div>
                    @endforeach

                    @foreach ($excepcionesDia as $exc)
                        <div class="rounded border border-neutral-400 bg-neutral-200 px-2 py-1 text-neutral-800">
                            <p class="font-semibold">{{ __('messages.estados.'.$exc->tipo) }}</p>
                            <p>{{ $exc->fecha_hora_inicio->format('H:i') }} – {{ $exc->fecha_hora_fin->format('H:i') }}</p>
                            @if (! empty($exc->motivo))
                                <p class="text-neutral-600">{{ $exc->motivo }}</p>
                            @endif
                        </div>
                    @endforeach

                    @foreach ($citasDia as $cita)
                        @php
                            $esPasada = $cita->fecha_hora_fin->copy()->shiftTimezone($tz)->lte($ahora);
                            $clienteNombre = $cita->usuario
                                ? $cita->usuario->name
                                : ($cita->nombre_contacto ?? __('messages.fallbacks.usuario_sin_cuenta'));
                        @endphp
                        <a
                            href="{{ route('admin.citas.show', $cita->id) }}"
                            class="block rounded border px-2 py-1.5 transition {{ $esPasada ? 'border-neutral-300 bg-neutral-100 text-neutral-600 hover:bg-neutral-200' : 'border-neutral-800 bg-neutral-900 text-white hover:bg-neutral-700' }}"
                        >
                            <p class="font-semibold">
                                {{ $cita->fecha_hora_inicio->format('H:i') }} – {{ $cita->fecha_hora_fin->format('H:i') }}
                            </p>
                            <p class="truncate {{ $esPasada ? 'text-neutral-500' : 'text-neutral-200' }}">{{ $clienteNombre }}</p>
                            @if ($esPasada)
                                <p class="mt-0.5 text-[11px] text-neutral-500">{{ __('messages.estados.finalizada') }}</p>
                            @endif
                        </a>
                    @endforeach

                    @if (count($tramosDia) === 0 && $excepcionesDia->isEmpty() && $citasDia->isEmpty())
                        <p class="py-1 text-neutral-500">{{ __('messages.empty.horario_dia') }}</p>
                    @endif
                </div>
            </section>
        @endforeach
    </div>

    {{-- Listado detallado de citas activas en la semana --}}
    <section aria-labelledby="citas-semana-heading" class="mt-8">
        <div class="mb-3 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h2 id="citas-semana-heading" class="text-base font-semibold text-neutral-900">
                {{ __('messages.citas.active_list_title') }}
            </h2>
            <p class="text-xs text-neutral-500">{{ __('messages.citas.more_active_note') }}</p>
        </div>

        @if ($citasSemana->isNotEmpty())
            <div class="overflow-x-auto rounded-md border border-neutral-200 bg-white">
                <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
                    <thead class="bg-neutral-50 text-xs font-semibold tracking-wide text-neutral-600 uppercase">
                        <tr>
                            <th scope="col" class="px-4 py-3">{{ __('messages.labels.fecha') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('messages.labels.cliente') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('messages.labels.servicios') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('messages.labels.duracion') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('messages.labels.precio_total') }}</th>
                            <th scope="col" class="px-4 py-3 text-right">{{ __('messages.labels.acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($citasSemana as $cita)
                            @php
                                $inicioCita = $cita->fecha_hora_inicio->copy()->shiftTimezone($tz);
                                $finCita = $cita->fecha_hora_fin->copy()->shiftTimezone($tz);
                                $esPasada = $finCita->lte($ahora);
                                $sinCuenta = $cita->usuario === null;
                                $clienteNombre = $sinCuenta
                                    ? ($cita->nombre_contacto ?? __('messages.fallbacks.usuario_sin_cuenta'))
                                    : $cita->usuario->name;
                                $serviciosMostrar = $cita->servicios->map(
                                    static fn ($servicio): string => $servicio->trashed()
                                        ? __('messages.fallbacks.servicio_eliminado', [
                                            'nombre' => $servicio->nombre,
                                            'fecha' => $servicio->deleted_at?->format('Y-m-d H:i:s'),
                                        ])
                                        : $servicio->nombre
                                )->implode(', ');
                                $duracionTotal = (int) $cita->servicios->sum('duracion_minutos');
                            @endphp
                            <tr class="{{ $esPasada ? 'bg-neutral-50/70 text-neutral-500 hover:bg-neutral-100' : 'hover:bg-neutral-50' }}">
                                <td class="whitespace-nowrap px-4 py-3 {{ $esPasada ? 'text-neutral-600' : 'text-neutral-900' }}">
                                    {{ $inicioCita->format('d/m/Y') }}
                                    <span class="block text-xs text-neutral-500">{{ $inicioCita->format('H:i') }} – {{ $finCita->format('H:i') }}</span>
                                    @if ($esPasada)
                                        <x-status-badge value="finalizada" class="mt-1" />
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-medium {{ $esPasada ? 'text-neutral-600' : 'text-neutral-900' }}">{{ $clienteNombre }}</p>
                                    @if ($sinCuenta)
                                        <x-status-badge value="sin_cuenta" class="mt-1" />
                                    @endif
                                </td>
                                <td class="px-4 py-3 {{ $esPasada ? 'text-neutral-500' : 'text-neutral-700' }}">
                                    {{ $serviciosMostrar ?: __('messages.labels.no_value') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 {{ $esPasada ? 'text-neutral-500' : 'text-neutral-700' }}">
                                    {{ __('messages.labels.minutes_abbr', ['min' => $duracionTotal]) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium {{ $esPasada ? 'text-neutral-600' : 'text-neutral-900' }}">
                                    {{ number_format((float) $cita->precio_total, 2, ',', '.') }} {{ $simboloMoneda((string) $cita->moneda) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <a
                                        href="{{ route('admin.citas.show', $cita->id) }}"
                                        class="inline-flex rounded-md border border-neutral-300 bg-white px-2.5 py-1.5 text-xs font-medium text-neutral-800 hover:bg-neutral-100"
                                    >
                                        {{ __('messages.buttons.view_detail') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state :message="__('messages.empty.citas_semana')" />
        @endif
    </section>
</x-layout>
