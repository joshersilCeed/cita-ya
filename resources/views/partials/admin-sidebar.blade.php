@php
    $navItems = [
        ['route' => 'admin.citas.index', 'match' => 'admin.citas.*', 'label' => __('messages.nav.citas')],
        ['route' => 'admin.clientes.index', 'match' => 'admin.clientes.*', 'label' => __('messages.nav.clientes')],
        ['route' => 'admin.horario-semanal.index', 'match' => 'admin.horario-semanal.*', 'label' => __('messages.nav.horario_semanal')],
        ['route' => 'admin.excepciones-agenda.index', 'match' => 'admin.excepciones-agenda.*', 'label' => __('messages.nav.excepciones_agenda')],
        ['route' => 'admin.servicios.index', 'match' => 'admin.servicios.*', 'label' => __('messages.nav.servicios')],
        ['route' => 'admin.mi-cuenta.show', 'match' => 'admin.mi-cuenta.*', 'label' => __('messages.nav.mi_cuenta')],
    ];
@endphp

<aside
    id="adminSidebar"
    aria-label="{{ __('messages.nav.admin_sidebar') }}"
    class="hidden w-full border-b border-neutral-200 bg-white md:block md:w-56 md:shrink-0 md:border-r md:border-b-0"
>
    <nav aria-label="{{ __('messages.nav.admin_sidebar') }}" class="flex flex-col gap-1 p-3">
        @foreach ($navItems as $item)
            @php
                $isActive = request()->routeIs($item['match']);
            @endphp
            <a
                href="{{ route($item['route']) }}"
                class="rounded-md px-3 py-2 text-sm font-medium transition {{ $isActive ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100 hover:text-neutral-900' }}"
                @if ($isActive) aria-current="page" @endif
            >
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</aside>
