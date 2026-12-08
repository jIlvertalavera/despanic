<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'DESPANIC S.A.') }} — Trazabilidad Tabacalera</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="font-sans antialiased min-h-screen" style="background-color: #EDE0B8; color: #181A18;">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->hasRole('Administrador General');
        $rolActual = $user?->getRoleNames()->first() ?? 'Usuario';

        $areas = [
            [
                'roles'  => ['Administrador General', 'Encargado Recepcion'],
                'label'  => '01 · Recepción',
                'route'  => Route::has('receptions.menu') ? route('receptions.menu') : (Route::has('lots_receptions.index') ? route('lots_receptions.index') : '#'),
                'active' => request()->routeIs('receptions.menu', 'lots_receptions.*', 'lots_details.*'),
                'sub'    => array_filter([
                    Route::has('lots_receptions.index') ? ['label' => 'Recepción de Lotes', 'url' => route('lots_receptions.index')] : null,
                    Route::has('lots_details.index')    ? ['label' => 'Detalles de Lote',   'url' => route('lots_details.index')]    : null,
                ]),
            ],
            [
                'roles'  => ['Administrador General', 'Encargado Pilones'],
                'label'  => '02 · Pilones',
                'route'  => Route::has('pilons.menu') ? route('pilons.menu') : (Route::has('pilons.index') ? route('pilons.index') : '#'),
                'active' => request()->routeIs('pilons.menu', 'pilons.*', 'pilon_origins.*', 'temperatures.*', 'events.*'),
                'sub'    => array_filter([
                    Route::has('pilons.index')        ? ['label' => 'Control de Pilones', 'url' => route('pilons.index')]        : null,
                    Route::has('pilon_origins.index') ? ['label' => 'Orígenes de Pilón',  'url' => route('pilon_origins.index')] : null,
                    Route::has('temperatures.index')  ? ['label' => 'Temperaturas',       'url' => route('temperatures.index')]  : null,
                    Route::has('events.index')        ? ['label' => 'Eventos y Virajes',  'url' => route('events.index')]        : null,
                ]),
            ],
            [
                'roles'  => ['Administrador General', 'Encargado Despalillo'],
                'label'  => '03 · Despalillo',
                'route'  => Route::has('destemmings.menu') ? route('destemmings.menu') : (Route::has('vein_destemmings.index') ? route('vein_destemmings.index') : '#'),
                'active' => request()->routeIs('destemmings.menu', 'destemming_preparations.*', 'vein_destemmings.*', 'destemming_deliveries.*', 'detailed_destemmings.*', 'destemming_drawers.*', 'destemming_closures.*'),
                'sub'    => array_filter([
                    Route::has('destemming_preparations.index') ? ['label' => 'Preparaciones',        'url' => route('destemming_preparations.index')] : null,
                    Route::has('destemming_deliveries.index')   ? ['label' => 'Entregas Base',        'url' => route('destemming_deliveries.index')]   : null,
                    Route::has('detailed_destemmings.index')    ? ['label' => 'Despalillo Detallado', 'url' => route('detailed_destemmings.index')]    : null,
                    Route::has('destemming_drawers.index')      ? ['label' => 'Cajones',              'url' => route('destemming_drawers.index')]      : null,
                    Route::has('vein_destemmings.index')        ? ['label' => 'Control de Vena',      'url' => route('vein_destemmings.index')]        : null,
                    Route::has('destemming_closures.index')     ? ['label' => 'Cierres',              'url' => route('destemming_closures.index')]     : null,
                ]),
            ],
            [
                'roles'  => ['Administrador General', 'Encargado Secadero'],
                'label'  => '04 · Secadero',
                'route'  => Route::has('dryings.menu') ? route('dryings.menu') : (Route::has('drying_receptions.index') ? route('drying_receptions.index') : '#'),
                'active' => request()->routeIs('dryings.menu', 'drying_receptions.*', 'drawers_entrys.*', 'oven_hornos.*', 'exit_dryings.*', 'drying_closures.*'),
                'sub'    => array_filter([
                    Route::has('drying_receptions.index') ? ['label' => 'Recepciones Secado', 'url' => route('drying_receptions.index')] : null,
                    Route::has('drawers_entrys.index')    ? ['label' => 'Entrada Cajones',    'url' => route('drawers_entrys.index')]    : null,
                    Route::has('oven_hornos.index')       ? ['label' => 'Control de Hornos',  'url' => route('oven_hornos.index')]       : null,
                    Route::has('exit_dryings.index')      ? ['label' => 'Salidas de Secado',  'url' => route('exit_dryings.index')]      : null,
                    Route::has('drying_closures.index')   ? ['label' => 'Cierres Secadero',   'url' => route('drying_closures.index')]   : null,
                ]),
            ],
            [
                'roles'  => ['Administrador General', 'Encargado Pacas'],
                'label'  => '05 · Empaque y Pacas',
                'route'  => Route::has('bales.menu') ? route('bales.menu') : (Route::has('bale_packagings.index') ? route('bale_packagings.index') : '#'),
                'active' => request()->routeIs('bales.menu', 'bale_dryings.*', 'bale_compositions.*', 'bale_packagings.*'),
                'sub'    => array_filter([
                    Route::has('bale_dryings.index')      ? ['label' => 'Pacas desde Secado', 'url' => route('bale_dryings.index')]      : null,
                    Route::has('bale_compositions.index') ? ['label' => 'Composición',        'url' => route('bale_compositions.index')] : null,
                    Route::has('bale_packagings.index')   ? ['label' => 'Empaque Final',      'url' => route('bale_packagings.index')]   : null,
                ]),
            ],
        ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 lg:min-h-screen flex-shrink-0 flex flex-col justify-between shadow-lg"
               style="background-color: #284B39; color: #FCF8EC;">
            <div>
                <div class="p-5 border-b flex items-center gap-3" style="border-color: rgba(238, 220, 166, 0.2);">
                    <img src="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}"
                         alt="Logo DESPANIC S.A."
                         class="w-11 h-11 rounded-full object-cover border-2 flex-shrink-0"
                         style="border-color: #C59B27;">
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold tracking-widest uppercase truncate" style="color: #FCF8EC;">
                            DESPANIC S.A.
                        </p>
                        <p class="text-[11px] truncate" style="color: #EEDCA6;">
                            Trazabilidad Tabacalera
                        </p>
                    </div>
                </div>

                <nav class="p-3 space-y-1.5">
                    @if (Route::has('dashboard'))
                        <a href="{{ route('dashboard') }}"
                           class="block px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('dashboard') ? 'shadow-sm' : 'hover:bg-white/10' }}"
                           style="{{ request()->routeIs('dashboard') ? 'background-color: #C59B27; color: #181A18;' : 'color: #FCF8EC;' }}">
                            Panel Principal
                        </a>
                    @endif

                    @foreach ($areas as $area)
                        @if ($user && $user->hasAnyRole($area['roles']))
                            <div class="group relative">
                                <a href="{{ $area['route'] }}"
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ $area['active'] ? 'shadow-sm' : 'hover:bg-white/10' }}"
                                   style="{{ $area['active'] ? 'background-color: #EEDCA6; color: #181A18;' : 'color: #FCF8EC;' }}">
                                    <span>{{ $area['label'] }}</span>
                                    @if (! empty($area['sub']))
                                        <span class="text-xs opacity-70">›</span>
                                    @endif
                                </a>

                                @if (! empty($area['sub']))
                                    <div class="hidden lg:group-hover:block absolute left-full top-0 ml-1 w-56 rounded-2xl border p-2 shadow-xl z-50"
                                         style="background-color: #FCF8EC; border-color: #DEC994;">
                                        <p class="px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest border-b mb-1"
                                           style="color: #8A7430; border-color: #DEC994;">
                                            {{ $area['label'] }}
                                        </p>
                                        @foreach ($area['sub'] as $item)
                                            <a href="{{ $item['url'] }}"
                                               class="block px-3 py-2 rounded-xl text-xs font-semibold transition hover:bg-[#EEDCA6]"
                                               style="color: #284B39;">
                                                {{ $item['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    @endforeach

                    @if ($isAdmin)
                        <div class="pt-3 mt-3 border-t space-y-1" style="border-color: rgba(238, 220, 166, 0.2);">
                            <p class="px-3.5 text-[10px] font-bold uppercase tracking-widest" style="color: #C59B27;">
                                Administración
                            </p>
                            @if (Route::has('employees.index'))
                                <a href="{{ route('employees.index') }}"
                                   class="block px-3.5 py-2 rounded-xl text-sm font-semibold transition hover:bg-white/10"
                                   style="{{ request()->routeIs('employees.*') ? 'background-color: #EEDCA6; color: #181A18;' : 'color: #FCF8EC;' }}">
                                    Empleados
                                </a>
                            @endif
                            @if (Route::has('tobacco_classes.index'))
                                <a href="{{ route('tobacco_classes.index') }}"
                                   class="block px-3.5 py-2 rounded-xl text-sm font-semibold transition hover:bg-white/10"
                                   style="{{ request()->routeIs('tobacco_classes.*') ? 'background-color: #EEDCA6; color: #181A18;' : 'color: #FCF8EC;' }}">
                                    Clases de Tabaco
                                </a>
                            @endif
                        </div>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t space-y-3" style="border-color: rgba(238, 220, 166, 0.2);">
                @if ($user)
                    <div class="px-1">
                        <p class="text-xs font-bold truncate" style="color: #FCF8EC;">{{ $user->name }}</p>
                        <p class="text-[11px] truncate" style="color: #EEDCA6;">{{ $rolActual }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-bold tracking-wide transition hover:opacity-90 shadow-sm"
                            style="background-color: #C59B27; color: #181A18;">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            {{ $slot }}
        </main>
    </div>

    @include('layouts.partials.ux-validation')
    @stack('scripts')
</body>
</html>
