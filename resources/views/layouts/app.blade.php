<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $appName = config('app.name');
        $tituloSistema = ($appName && $appName !== 'Laravel') ? $appName : 'DESPANIC S.A.';
    @endphp

    <title>{{ $tituloSistema }} — Trazabilidad</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|jetbrains-mono:500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('layouts.partials.erp-theme')
</head>
<body class="dp-erp-body min-h-screen">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->hasRole('Administrador General');
        $rolActual = $user?->getRoleNames()->first() ?? 'Usuario';
        $iniciales = collect(explode(' ', trim($user?->name ?? 'US')))
            ->filter()
            ->take(2)
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
            ->implode('');

        $actRecepcion  = request()->routeIs('receptions.menu', 'lots_receptions.*', 'lots_details.*');
        $actPilones    = request()->routeIs('pilons.menu', 'pilons.*', 'pilon_origins.*', 'temperatures.*', 'events.*');
        $actDespalillo = request()->routeIs('destemmings.menu', 'destemming_preparations.*', 'vein_destemmings.*', 'destemming_deliveries.*', 'detailed_destemmings.*', 'destemming_drawers.*', 'destemming_closures.*');
        $actSecadero   = request()->routeIs('dryings.menu', 'drying_receptions.*', 'drawers_entrys.*', 'oven_hornos.*', 'exit_dryings.*', 'drying_closures.*');
        $actPacas      = request()->routeIs('bales.menu', 'bale_dryings.*', 'bale_compositions.*', 'bale_packagings.*');

        $areaActivaLabel = 'Resumen General';
        if ($actRecepcion) {
            $areaActivaLabel = '01 · Recepción';
        } elseif ($actPilones) {
            $areaActivaLabel = '02 · Pilones y Fermentación';
        } elseif ($actDespalillo) {
            $areaActivaLabel = '03 · Despalillo';
        } elseif ($actSecadero) {
            $areaActivaLabel = '04 · Secadero y Hornos';
        } elseif ($actPacas) {
            $areaActivaLabel = '05 · Empaque y Pacas';
        } elseif (request()->routeIs('employees.*')) {
            $areaActivaLabel = 'Catálogos · Empleados';
        } elseif (request()->routeIs('tobacco_classes.*')) {
            $areaActivaLabel = 'Catálogos · Clases de Tabaco';
        }
    @endphp

    <div class="min-h-screen flex bg-[#F6F7F8]">
        <div id="dp-sidebar-backdrop"
             class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"
             onclick="window.DespanicNav?.closeSidebar()"></div>

        <aside id="dp-sidebar"
               class="fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen flex flex-col justify-between transition-transform duration-200 border-r border-zinc-800"
               style="background-color: #111315;">

            <div class="flex flex-col min-h-0 flex-1">
                <div class="h-14 px-4 border-b border-zinc-800/90 flex items-center justify-between gap-2.5">
                    <a href="{{ Route::has('dashboard') ? route('dashboard') : '/' }}" class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}"
                             alt="DESPANIC S.A."
                             class="w-8 h-8 rounded-md object-cover border border-zinc-700 flex-shrink-0">
                        <div class="min-w-0">
                            <p class="text-[13px] font-bold tracking-tight text-white truncate">DESPANIC S.A.</p>
                            <p class="text-[10px] text-zinc-400 truncate">Planta Estelí</p>
                        </div>
                    </a>

                    <button type="button"
                            onclick="window.DespanicNav?.closeSidebar()"
                            class="lg:hidden p-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-800"
                            aria-label="Cerrar menú">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto dp-sidebar-scroll px-3 py-4 space-y-1">
                    @if (Route::has('dashboard'))
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[13px] font-medium transition {{ request()->routeIs('dashboard') ? 'bg-zinc-800 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Resumen General</span>
                        </a>
                    @endif

                    <p class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-wider text-zinc-500">
                        Operaciones
                    </p>

                    {{-- Área 01: Recepción --}}
                    @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Recepcion']))
                        <div class="space-y-0.5">
                            <div class="flex items-center rounded-md transition {{ $actRecepcion ? 'bg-zinc-800/90 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                                <a href="{{ Route::has('receptions.menu') ? route('receptions.menu') : (Route::has('lots_receptions.index') ? route('lots_receptions.index') : '#') }}"
                                   class="flex-1 flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium min-w-0">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ $actRecepcion ? 'text-white' : 'text-zinc-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <span class="truncate">Recepción</span>
                                </a>
                                <button type="button" data-accordion-toggle="area-recepcion" aria-expanded="{{ $actRecepcion ? 'true' : 'false' }}" class="px-2 py-2 text-zinc-500 hover:text-zinc-200 focus:outline-none">
                                    <svg data-chevron="area-recepcion" class="w-3.5 h-3.5 transition-transform duration-150 {{ $actRecepcion ? 'rotate-180 text-zinc-200' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                            <div id="area-recepcion" class="{{ $actRecepcion ? '' : 'hidden' }} pl-4 pr-1 space-y-0.5 border-l border-zinc-800 ml-5 my-1">
                                @if (Route::has('lots_receptions.index'))
                                    <a href="{{ route('lots_receptions.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('lots_receptions.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Recepción de Lotes</a>
                                @endif
                                @if (Route::has('lots_details.index'))
                                    <a href="{{ route('lots_details.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('lots_details.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Detalles de Lote</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Área 02: Pilones --}}
                    @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Pilones']))
                        <div class="space-y-0.5">
                            <div class="flex items-center rounded-md transition {{ $actPilones ? 'bg-zinc-800/90 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                                <a href="{{ Route::has('pilons.menu') ? route('pilons.menu') : (Route::has('pilons.index') ? route('pilons.index') : '#') }}"
                                   class="flex-1 flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium min-w-0">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ $actPilones ? 'text-white' : 'text-zinc-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <span class="truncate">Pilones y Fermentación</span>
                                </a>
                                <button type="button" data-accordion-toggle="area-pilones" aria-expanded="{{ $actPilones ? 'true' : 'false' }}" class="px-2 py-2 text-zinc-500 hover:text-zinc-200 focus:outline-none">
                                    <svg data-chevron="area-pilones" class="w-3.5 h-3.5 transition-transform duration-150 {{ $actPilones ? 'rotate-180 text-zinc-200' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                            <div id="area-pilones" class="{{ $actPilones ? '' : 'hidden' }} pl-4 pr-1 space-y-0.5 border-l border-zinc-800 ml-5 my-1">
                                @if (Route::has('pilons.index'))
                                    <a href="{{ route('pilons.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('pilons.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Control de Pilones</a>
                                @endif
                                @if (Route::has('pilon_origins.index'))
                                    <a href="{{ route('pilon_origins.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('pilon_origins.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Orígenes de Pilón</a>
                                @endif
                                @if (Route::has('temperatures.index'))
                                    <a href="{{ route('temperatures.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('temperatures.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Temperaturas</a>
                                @endif
                                @if (Route::has('events.index'))
                                    <a href="{{ route('events.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('events.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Eventos y Virajes</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Área 03: Despalillo --}}
                    @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Despalillo']))
                        <div class="space-y-0.5">
                            <div class="flex items-center rounded-md transition {{ $actDespalillo ? 'bg-zinc-800/90 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                                <a href="{{ Route::has('destemmings.menu') ? route('destemmings.menu') : (Route::has('vein_destemmings.index') ? route('vein_destemmings.index') : '#') }}"
                                   class="flex-1 flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium min-w-0">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ $actDespalillo ? 'text-white' : 'text-zinc-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <span class="truncate">Despalillo</span>
                                </a>
                                <button type="button" data-accordion-toggle="area-despalillo" aria-expanded="{{ $actDespalillo ? 'true' : 'false' }}" class="px-2 py-2 text-zinc-500 hover:text-zinc-200 focus:outline-none">
                                    <svg data-chevron="area-despalillo" class="w-3.5 h-3.5 transition-transform duration-150 {{ $actDespalillo ? 'rotate-180 text-zinc-200' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                            <div id="area-despalillo" class="{{ $actDespalillo ? '' : 'hidden' }} pl-4 pr-1 space-y-0.5 border-l border-zinc-800 ml-5 my-1">
                                @if (Route::has('destemming_preparations.index'))
                                    <a href="{{ route('destemming_preparations.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('destemming_preparations.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Preparaciones</a>
                                @endif
                                @if (Route::has('destemming_deliveries.index'))
                                    <a href="{{ route('destemming_deliveries.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('destemming_deliveries.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Entregas Base</a>
                                @endif
                                @if (Route::has('detailed_destemmings.index'))
                                    <a href="{{ route('detailed_destemmings.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('detailed_destemmings.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Despalillo Detallado</a>
                                @endif
                                @if (Route::has('destemming_drawers.index'))
                                    <a href="{{ route('destemming_drawers.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('destemming_drawers.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Cajones</a>
                                @endif
                                @if (Route::has('vein_destemmings.index'))
                                    <a href="{{ route('vein_destemmings.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('vein_destemmings.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Control de Vena</a>
                                @endif
                                @if (Route::has('destemming_closures.index'))
                                    <a href="{{ route('destemming_closures.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('destemming_closures.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Cierres Despalillo</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Área 04: Secadero --}}
                    @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Secadero']))
                        <div class="space-y-0.5">
                            <div class="flex items-center rounded-md transition {{ $actSecadero ? 'bg-zinc-800/90 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                                <a href="{{ Route::has('dryings.menu') ? route('dryings.menu') : (Route::has('drying_receptions.index') ? route('drying_receptions.index') : '#') }}"
                                   class="flex-1 flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium min-w-0">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ $actSecadero ? 'text-white' : 'text-zinc-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707" />
                                    </svg>
                                    <span class="truncate">Secadero y Hornos</span>
                                </a>
                                <button type="button" data-accordion-toggle="area-secadero" aria-expanded="{{ $actSecadero ? 'true' : 'false' }}" class="px-2 py-2 text-zinc-500 hover:text-zinc-200 focus:outline-none">
                                    <svg data-chevron="area-secadero" class="w-3.5 h-3.5 transition-transform duration-150 {{ $actSecadero ? 'rotate-180 text-zinc-200' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                            <div id="area-secadero" class="{{ $actSecadero ? '' : 'hidden' }} pl-4 pr-1 space-y-0.5 border-l border-zinc-800 ml-5 my-1">
                                @if (Route::has('drying_receptions.index'))
                                    <a href="{{ route('drying_receptions.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('drying_receptions.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Recepciones Secado</a>
                                @endif
                                @if (Route::has('drawers_entrys.index'))
                                    <a href="{{ route('drawers_entrys.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('drawers_entrys.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Entrada Cajones</a>
                                @endif
                                @if (Route::has('oven_hornos.index'))
                                    <a href="{{ route('oven_hornos.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('oven_hornos.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Control de Hornos</a>
                                @endif
                                @if (Route::has('exit_dryings.index'))
                                    <a href="{{ route('exit_dryings.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('exit_dryings.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Salidas de Secado</a>
                                @endif
                                @if (Route::has('drying_closures.index'))
                                    <a href="{{ route('drying_closures.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('drying_closures.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Cierres Secadero</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Área 05: Pacas --}}
                    @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Pacas']))
                        <div class="space-y-0.5">
                            <div class="flex items-center rounded-md transition {{ $actPacas ? 'bg-zinc-800/90 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                                <a href="{{ Route::has('bales.menu') ? route('bales.menu') : (Route::has('bale_packagings.index') ? route('bale_packagings.index') : '#') }}"
                                   class="flex-1 flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium min-w-0">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ $actPacas ? 'text-white' : 'text-zinc-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                    </svg>
                                    <span class="truncate">Empaque y Pacas</span>
                                </a>
                                <button type="button" data-accordion-toggle="area-pacas" aria-expanded="{{ $actPacas ? 'true' : 'false' }}" class="px-2 py-2 text-zinc-500 hover:text-zinc-200 focus:outline-none">
                                    <svg data-chevron="area-pacas" class="w-3.5 h-3.5 transition-transform duration-150 {{ $actPacas ? 'rotate-180 text-zinc-200' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                            <div id="area-pacas" class="{{ $actPacas ? '' : 'hidden' }} pl-4 pr-1 space-y-0.5 border-l border-zinc-800 ml-5 my-1">
                                @if (Route::has('bale_dryings.index'))
                                    <a href="{{ route('bale_dryings.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('bale_dryings.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Pacas desde Secado</a>
                                @endif
                                @if (Route::has('bale_compositions.index'))
                                    <a href="{{ route('bale_compositions.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('bale_compositions.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Composición</a>
                                @endif
                                @if (Route::has('bale_packagings.index'))
                                    <a href="{{ route('bale_packagings.index') }}" class="block px-2.5 py-1.5 rounded text-xs transition {{ request()->routeIs('bale_packagings.*') ? 'text-white bg-zinc-800/70 font-medium' : 'text-zinc-400 hover:text-zinc-100' }}">Empaque Final</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($isAdmin)
                        <p class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-wider text-zinc-500">
                            Catálogos
                        </p>

                        @if (Route::has('employees.index'))
                            <a href="{{ route('employees.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[13px] font-medium transition {{ request()->routeIs('employees.*') ? 'bg-zinc-800 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Empleados</span>
                            </a>
                        @endif

                        @if (Route::has('tobacco_classes.index'))
                            <a href="{{ route('tobacco_classes.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[13px] font-medium transition {{ request()->routeIs('tobacco_classes.*') ? 'bg-zinc-800 text-white' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                <span>Clases de Tabaco</span>
                            </a>
                        @endif
                    @endif
                </nav>
            </div>

            <div class="p-3 border-t border-zinc-800/90">
                @if ($user)
                    <div class="flex items-center gap-2.5 px-2 py-1.5 mb-2">
                        <div class="w-8 h-8 rounded-md bg-zinc-800 border border-zinc-700 text-zinc-200 text-xs font-semibold flex items-center justify-center flex-shrink-0">
                            {{ $iniciales ?: 'US' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-zinc-100 truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-zinc-400 truncate">{{ $rolActual }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-md text-xs font-medium text-zinc-300 bg-zinc-900 hover:bg-zinc-800 hover:text-white border border-zinc-800 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 h-14 px-4 sm:px-8 flex items-center justify-between gap-4 border-b border-zinc-200 bg-white">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            onclick="window.DespanicNav?.openSidebar()"
                            class="lg:hidden p-1.5 rounded-md border border-zinc-200 text-zinc-600 hover:bg-zinc-100"
                            aria-label="Abrir navegación">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="flex items-center gap-2 text-xs sm:text-sm min-w-0">
                        <span class="font-medium text-zinc-400 hidden sm:inline">DESPANIC S.A.</span>
                        <span class="text-zinc-300 hidden sm:inline">/</span>
                        <span class="font-semibold text-zinc-900 truncate">{{ $areaActivaLabel }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 text-xs text-zinc-500">
                    <span class="dp-mono hidden sm:inline">{{ now()->format('d/m/Y') }}</span>
                    <span class="hidden sm:inline text-zinc-300">|</span>
                    <span class="font-medium text-zinc-700">{{ $rolActual }}</span>
                </div>
            </header>

            {{-- Slot de encabezado para vistas que usan <x-slot name="header"> --}}
            @isset($header)
                <div class="dp-page-header bg-white border-b border-zinc-200">
                    <div class="max-w-[1400px] mx-auto px-4 sm:px-8 py-4">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <main class="flex-1 min-w-0">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        window.DespanicNav = {
            openSidebar() {
                document.getElementById('dp-sidebar')?.classList.remove('-translate-x-full');
                document.getElementById('dp-sidebar-backdrop')?.classList.remove('hidden');
            },
            closeSidebar() {
                document.getElementById('dp-sidebar')?.classList.add('-translate-x-full');
                document.getElementById('dp-sidebar-backdrop')?.classList.add('hidden');
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-accordion-toggle]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-accordion-toggle');
                    const panel = document.getElementById(targetId);
                    const chevron = document.querySelector(`[data-chevron="${targetId}"]`);
                    if (!panel) return;

                    const isHidden = panel.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                    if (chevron) {
                        chevron.classList.toggle('rotate-180', !isHidden);
                    }
                });
            });
        });
    </script>

    @include('layouts.partials.ux-validation')
    @stack('scripts')

    @include('layouts.partials.ux-validation')
    @include('layouts.partials.delete-modal')
    @stack('scripts')
</body>
</html>

