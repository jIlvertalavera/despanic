<x-app-layout>
    @php
        $hasPilons = \Illuminate\Support\Facades\Schema::hasTable('pilons');
        $hasOrigins = \Illuminate\Support\Facades\Schema::hasTable('pilon_origins');
        $hasEvents = \Illuminate\Support\Facades\Schema::hasTable('events');
        $hasTemps = \Illuminate\Support\Facades\Schema::hasTable('temperatures');

        $pilonesRows = $hasPilons
            ? \Illuminate\Support\Facades\DB::table('pilons')->orderByDesc('id')->get()
            : collect();

        $pilonesCount = $pilonesRows->count();

        $totalLibras = 0;
        if ($hasPilons) {
            foreach (['weight', 'total_pounds', 'pounds', 'initial_weight', 'quantity'] as $colPeso) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('pilons', $colPeso)) {
                    $totalLibras = (float) \Illuminate\Support\Facades\DB::table('pilons')->sum($colPeso);
                    break;
                }
            }
        }

        $origenesCount = $hasOrigins ? (int) \Illuminate\Support\Facades\DB::table('pilon_origins')->count() : 0;
        $eventosCount = $hasEvents ? (int) \Illuminate\Support\Facades\DB::table('events')->count() : 0;

        $tempsRows = $hasTemps
            ? \Illuminate\Support\Facades\DB::table('temperatures')->orderByDesc('id')->limit(200)->get()
            : collect();

        $tempsCount = $hasTemps ? (int) \Illuminate\Support\Facades\DB::table('temperatures')->count() : 0;

        $obtenerTemp = function ($t) {
            foreach (['temperature_fahrenheit', 'temperature', 'temp', 'celsius', 'value', 'reading'] as $colTemp) {
                if (isset($t->$colTemp) && is_numeric($t->$colTemp)) {
                    return (float) $t->$colTemp;
                }
            }
            return null;
        };

        $obtenerCodigoPilon = function ($row) use ($pilonesRows) {
            if (!empty($row->pilon_code)) {
                return trim((string) $row->pilon_code);
            }
            if (!empty($row->code)) {
                return trim((string) $row->code);
            }
            if (isset($row->pilon_id)) {
                $pilonRel = $pilonesRows->firstWhere('id', $row->pilon_id);
                if ($pilonRel) {
                    return trim((string) (
                        $pilonRel->number
                        ?? $pilonRel->code
                        ?? $pilonRel->pilon_code
                        ?? ('Pilón #' . $pilonRel->id)
                    ));
                }
                return 'Pilón #' . $row->pilon_id;
            }
            return trim((string) ($row->number ?? ('Pilón #' . ($row->id ?? 1))));
        };

        $tempValues = $tempsRows->map($obtenerTemp)->filter(fn($v) => $v !== null);
        $tempPromedio = $tempValues->count() > 0 ? round($tempValues->avg(), 1) : 0;

        $listaPilonesCodigo = $pilonesRows->map(function ($p) {
            return trim((string) ($p->number ?? $p->code ?? $p->pilon_code ?? ('Pilón #' . $p->id)));
        })->filter()->unique()->values();

        $lecturasChart = $tempsRows->map(function ($t) use ($obtenerTemp, $obtenerCodigoPilon) {
            $tempVal = $obtenerTemp($t) ?? 0;
            $codigoPilon = $obtenerCodigoPilon($t);

            $fechaRaw = $t->date_time ?? $t->recorded_at ?? $t->date ?? $t->created_at ?? now();
            try {
                $cFecha = \Carbon\Carbon::parse($fechaRaw);
            } catch (\Throwable $e) {
                $cFecha = now();
            }

            return [
                'pilon'       => $codigoPilon,
                'temperatura' => $tempVal,
                'fecha_corta' => $cFecha->format('d/m'),
                'detalle'     => $cFecha->format('d/m/Y, H:i:s') . ' · ' . number_format($tempVal, 2) . ' °F',
            ];
        })->values();

        $pilonesConLecturas = $lecturasChart->pluck('pilon')->filter()->unique()->values();
        $opcionesSelectPilon = $pilonesConLecturas->isNotEmpty()
            ? $pilonesConLecturas->merge($listaPilonesCodigo)->unique()->values()
            : $listaPilonesCodigo;

        $pilonInicial = $pilonesConLecturas->first() ?? $listaPilonesCodigo->first() ?? '';

        $ultimosPorPilon = $lecturasChart->groupBy('pilon')->map(function ($items, $pilonCodigo) {
            $primero = $items->first();
            $tempActual = (float) ($primero['temperatura'] ?? 0);
            return [
                'pilon'       => $pilonCodigo,
                'temperatura' => $tempActual,
                'alta'        => $tempActual >= 100,
            ];
        })->values();

        $pilonesSobreReferencia = $ultimosPorPilon->where('alta', true)->count();

        $bitacoraEventos = $hasEvents
            ? \Illuminate\Support\Facades\DB::table('events')->orderByDesc('id')->limit(5)->get()->map(function ($ev) use ($obtenerCodigoPilon) {
                $codigoPilon = $obtenerCodigoPilon($ev);

                $fechaRaw = $ev->date ?? $ev->event_date ?? $ev->created_at ?? now();
                try {
                    $fechaFmt = \Carbon\Carbon::parse($fechaRaw)->format('d/m, H:i');
                } catch (\Throwable $e) {
                    $fechaFmt = now()->format('d/m, H:i');
                }

                return (object) [
                    'pilon'         => $codigoPilon,
                    'evento'        => $ev->event_type ?? $ev->type ?? $ev->title ?? 'Giro de pilón',
                    'observaciones' => $ev->observations ?? $ev->description ?? $ev->notes ?? 'Registro de fermentación.',
                    'fecha'         => $fechaFmt,
                ];
            })
            : collect();
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-7xl mx-auto space-y-6">

            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold inline-flex items-center gap-2 hover:underline" style="color: #2d5743;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Volver al Panel Principal</span>
                </a>

                <span class="px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full border inline-flex items-center gap-2"
                      style="background-color: #F6EBCB; border-color: #C59B27; color: #2d5743;">
                    <span class="w-2 h-2 rounded-full" style="background-color: #2d5743;"></span>
                    Área 02 · Fermentación
                </span>
            </div>

            <div class="rounded-3xl p-6 sm:p-8 border shadow-sm space-y-6" style="background-color: #2d5743; border-color: #234434;">
                <div class="space-y-2">
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                        Tiempo, temperatura y tradición
                    </p>
                    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                        Pilones y Fermentación<span style="color: #C59B27;">.</span>
                    </h1>
                    <p class="text-sm sm:text-base max-w-2xl leading-relaxed" style="color: #F6EBCB;">
                        Cada giro transforma la hoja. Controla el proceso, conecta sus orígenes y acompaña la evolución de cada pilón, de principio a fin.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl border text-xs font-semibold"
                     style="background-color: rgba(246, 235, 203, 0.12); border-color: rgba(238, 220, 166, 0.35); color: #F6EBCB;">
                    <svg class="w-4 h-4" style="color: #EEDCA6;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-7 4 14 3-7h4"></path>
                    </svg>
                    <span>Seguimiento de proceso</span>
                </div>

                <div class="pt-6 border-t grid grid-cols-2 lg:grid-cols-4 gap-6" style="border-color: rgba(238, 220, 166, 0.25);">
                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.5L2.5 7.5 12 12.5l9.5-5L12 2.5zm-7.1 8.2L2.5 12l9.5 5 9.5-5-2.4-1.3L12 14.6l-7.1-3.9zm0 4.5L2.5 16.5 12 21.5l9.5-5-2.4-1.3L12 19.1l-7.1-3.9z"/>
                            </svg>
                            <span>Pilones en seguimiento</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($pilonesCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">pilones</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span>Tabaco en pilones</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ number_format($totalLibras, 0, '.', ',') }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lb</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span>Temperatura promedio</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ $tempPromedio }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">°F</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            <span>Giros registrados</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($eventosCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">giros</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #2d5743;">Todo el proceso, bajo control</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">Elige un módulo para continuar con la fermentación.</p>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-wider" style="color: #3A5A40;">
                        04 módulos conectados
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2.5L2.5 7.5 12 12.5l9.5-5L12 2.5zm-7.1 8.2L2.5 12l9.5 5 9.5-5-2.4-1.3L12 14.6l-7.1-3.9zm0 4.5L2.5 16.5 12 21.5l9.5-5-2.4-1.3L12 19.1l-7.1-3.9z"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 01</span>
                            </div>

                            <h3 class="text-2xl font-bold" style="color: #2d5743;">Pilones Activos</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Administra la creación, estado actual y seguimiento de los pilones de fermentación en planta.
                            </p>

                            <div class="pt-4 border-t text-xs mb-6 font-semibold" style="border-color: #D4C392; color: #2d5743;">
- {{ $pilonesCount }} pilones en seguimiento
                            </div>
                        </div>

                        <a href="{{ route('pilons.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Gestionar Pilones</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 02</span>
                            </div>

                            <h3 class="text-2xl font-bold" style="color: #2d5743;">Orígenes de Pilón</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Control y trazabilidad de la procedencia de los lotes que conforman cada pilón.
                            </p>

                            <div class="pt-4 border-t text-xs mb-6 font-semibold" style="border-color: #D4C392; color: #2d5743;">
- {{ $origenesCount }} lotes de origen vinculados
                            </div>
                        </div>

                        <a href="{{ route('pilon_origins.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Ver Orígenes</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 03</span>
                            </div>

                            <h3 class="text-2xl font-bold" style="color: #2d5743;">Eventos y Giros</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Registro de movimientos, volteos y eventos importantes durante el proceso de fermentación.
                            </p>

                            <div class="pt-4 border-t text-xs mb-6 font-semibold" style="border-color: #D4C392; color: #2d5743;">
- {{ $eventosCount }} eventos en la bitácora
                            </div>
                        </div>

                        <a href="{{ route('events.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Gestionar Eventos</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 04</span>
                            </div>

                            <h3 class="text-2xl font-bold" style="color: #2d5743;">Temperaturas</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Monitoreo diario de los registros térmicos para dar seguimiento a la fermentación del tabaco.
                            </p>

                            <div class="pt-4 border-t text-xs mb-6 font-semibold" style="border-color: #D4C392; color: #2d5743;">
- {{ $tempsCount }} lecturas registradas
                            </div>
                        </div>

                        <a href="{{ route('temperatures.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Control de Temperaturas</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl p-6 sm:p-7 border shadow-sm space-y-5" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold flex items-center gap-2" style="color: #2d5743;">
                            <svg class="w-5 h-5" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span>Evolución de temperatura</span>
                        </h3>
                        <p id="subtituloTempPilon" class="text-xs mt-0.5" style="color: #3A5A40;">
                            Lecturas registradas · {{ $pilonInicial ?: 'Sin pilón' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <select id="selectPilonTemp"
                                onchange="cambiarPilonTemp(this.value)"
                                class="px-4 py-2 rounded-xl border text-xs font-bold focus:outline-none"
                                style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            @forelse ($opcionesSelectPilon as $codPilon)
                                <option value="{{ $codPilon }}" {{ $codPilon === $pilonInicial ? 'selected' : '' }}>{{ $codPilon }}</option>
                            @empty
                                <option value="">Sin pilones</option>
                            @endforelse
                        </select>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btn6Lecturas" onclick="cambiarLimiteLecturas(6)"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                6 lecturas
                            </button>
                            <button type="button" id="btn12Lecturas" onclick="cambiarLimiteLecturas(12)"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                12 lecturas
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-baseline gap-2">
                    <span id="ultimaTempValor" class="text-4xl font-bold" style="color: #2d5743;">0</span>
                    <span class="text-xs" style="color: #3A5A40;">°F · Última lectura</span>
                </div>

                <div class="h-60">
                    <canvas id="chartEvolucionTemperatura"></canvas>
                </div>

                <p id="detalleUltimaLecturaTemp" class="pt-3 border-t text-xs" style="border-color: #D4C392; color: #3A5A40;">
                    Sin lecturas térmicas registradas.
                </p>
            </div>

            <div class="rounded-3xl p-6 sm:p-7 border shadow-sm space-y-4" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold" style="color: #2d5743;">Atención al proceso</h3>
                        <p class="text-xs mt-0.5" style="color: #3A5A40;">Visibilidad del último registro térmico de cada pilón.</p>
                    </div>
                    <svg class="w-5 h-5" style="color: #3A5A40;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-7 4 14 3-7h4"></path>
                    </svg>
                </div>

                <div class="space-y-3">
                    @forelse ($ultimosPorPilon as $itemTemp)
                        <div class="rounded-2xl px-5 py-3.5 border flex items-center justify-between"
                             style="background-color: #EEDCA6; border-color: #C59B27;">
                            <span class="inline-flex items-center gap-2 text-sm font-bold" style="color: #2d5743;">
                                <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2.5L2.5 7.5 12 12.5l9.5-5L12 2.5zm-7.1 8.2L2.5 12l9.5 5 9.5-5-2.4-1.3L12 14.6l-7.1-3.9zm0 4.5L2.5 16.5 12 21.5l9.5-5-2.4-1.3L12 19.1l-7.1-3.9z"/>
                                </svg>
                                <span>{{ $itemTemp['pilon'] }}</span>
                            </span>
                            <span class="text-base font-bold" style="color: {{ $itemTemp['alta'] ? '#8A5A10' : '#2d5743' }};">
                                {{ number_format($itemTemp['temperatura'], 2) }} °F
                            </span>
                        </div>
                    @empty
                        <div class="rounded-2xl px-5 py-4 border text-xs" style="background-color: #EEDCA6; border-color: #C59B27; color: #3A5A40;">
                            Aún no hay lecturas térmicas por pilón.
                        </div>
                    @endforelse
                </div>

                <p class="text-xs pt-1" style="color: #3A5A40;">
                    {{ $pilonesSobreReferencia }} pilón(es) con lectura ≥ 100 °F. La línea de referencia es visual; ajusta los controles al protocolo de tu planta.
                </p>
            </div>

            <div class="rounded-3xl border shadow-sm overflow-hidden" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="p-6 flex items-center justify-between gap-4 border-b" style="border-color: #D4C392;">
                    <div>
                        <h3 class="text-lg font-bold" style="color: #2d5743;">Bitácora de Eventos y Giros</h3>
                        <p class="text-xs mt-0.5" style="color: #3A5A40;">Cada intervención forma parte de la historia del pilón.</p>
                    </div>
                    <a href="{{ route('events.index') }}"
                       class="text-xs font-semibold inline-flex items-center gap-1.5 hover:underline"
                       style="color: #2d5743;">
                        <span>Ver bitácora</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs font-semibold border-b"
                                style="background-color: #EEDCA6; border-color: #D4C392; color: #2d5743;">
                                <th class="py-3.5 px-6">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2.5L2.5 7.5 12 12.5l9.5-5L12 2.5zm-7.1 8.2L2.5 12l9.5 5 9.5-5-2.4-1.3L12 14.6l-7.1-3.9zm0 4.5L2.5 16.5 12 21.5l9.5-5-2.4-1.3L12 19.1l-7.1-3.9z"/>
                                        </svg>
                                        <span>Pilón</span>
                                    </span>
                                </th>
                                <th class="py-3.5 px-6">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                        <span>Evento</span>
                                    </span>
                                </th>
                                <th class="py-3.5 px-6">Observaciones</th>
                                <th class="py-3.5 px-6">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-4 h-4 shrink-0" style="color: #3A5A40;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span>Fecha y hora</span>
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-xs" style="border-color: #D4C392; color: #2d5743;">
                            @forelse ($bitacoraEventos as $ev)
                                <tr class="transition hover:bg-[#EEDCA6]/50">
                                    <td class="py-4 px-6 font-bold text-sm" style="color: #2d5743;">
                                        <span class="inline-flex items-center gap-2">
                                            <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 2.5L2.5 7.5 12 12.5l9.5-5L12 2.5zm-7.1 8.2L2.5 12l9.5 5 9.5-5-2.4-1.3L12 14.6l-7.1-3.9zm0 4.5L2.5 16.5 12 21.5l9.5-5-2.4-1.3L12 19.1l-7.1-3.9z"/>
                                            </svg>
                                            <span>{{ $ev->pilon }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold border"
                                              style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                            <svg class="w-3.5 h-3.5 shrink-0" style="color: #2d5743;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                            <span>{{ $ev->evento }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ $ev->observaciones }}</td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ $ev->fecha }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 px-6 text-center text-xs" style="color: #8A7430;">
                                        Aún no hay eventos registrados en la bitácora.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t text-xs" style="background-color: #F6EBCB; border-color: #D4C392; color: #3A5A40;">
                    Registros operativos del sistema · Base de datos DESPANIC S.A.
                </div>
            </div>

            <div class="pt-2 border-t flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs" style="border-color: #C59B27; color: #3A5A40;">
                <span>© {{ date('Y') }} DESPANIC S.A. · Trazabilidad Tabacalera</span>
                <span>Área 02 · Pilones y Fermentación</span>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const todasLasLecturas = {{ \Illuminate\Support\Js::from($lecturasChart) }};
        let pilonActual = (document.getElementById('selectPilonTemp')?.value || '').trim();
        let limiteLecturas = 6;
        let chartTemp = null;

        function renderizarGraficoTemperatura() {
            const pilonNorm = pilonActual.toLowerCase();

            let filtradas = todasLasLecturas.filter(item => {
                const itemPilon = (item.pilon || '').toString().trim().toLowerCase();
                return !pilonNorm || itemPilon === pilonNorm;
            });

            if (filtradas.length === 0 && todasLasLecturas.length > 0) {
                filtradas = todasLasLecturas;
            }

            filtradas = filtradas.slice(0, limiteLecturas).reverse();

            const ultima = filtradas.length > 0 ? filtradas[filtradas.length - 1] : null;
            document.getElementById('ultimaTempValor').textContent = ultima ? ultima.temperatura : '0';
            document.getElementById('subtituloTempPilon').textContent = `Lecturas registradas · ${pilonActual || 'Sin pilón'}`;
            document.getElementById('detalleUltimaLecturaTemp').textContent = ultima
                ? ultima.detalle
                : `Sin lecturas térmicas registradas para ${pilonActual || 'este pilón'}.`;

            const canvas = document.getElementById('chartEvolucionTemperatura');
            if (!canvas || typeof Chart === 'undefined') return;

            if (chartTemp) chartTemp.destroy();

            chartTemp = new Chart(canvas, {
                type: 'line',
                data: {
                    labels: filtradas.map(f => f.fecha_corta),
                    datasets: [{
                        label: 'Temperatura (°F)',
                        data: filtradas.map(f => f.temperatura),
                        borderColor: '#2d5743',
                        backgroundColor: 'rgba(197, 155, 39, 0.25)',
                        pointBackgroundColor: '#C59B27',
                        pointBorderColor: '#2d5743',
                        pointRadius: 5,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.25
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#3A5A40', font: { size: 11 } } },
                        y: { grid: { color: '#D4C392' }, ticks: { color: '#3A5A40', font: { size: 11 }, callback: v => v + '°' } }
                    }
                }
            });
        }

        function cambiarPilonTemp(nuevoPilon) {
            pilonActual = (nuevoPilon || '').trim();
            renderizarGraficoTemperatura();
        }

        function cambiarLimiteLecturas(cant) {
            limiteLecturas = cant;
            const b6 = document.getElementById('btn6Lecturas');
            const b12 = document.getElementById('btn12Lecturas');
            if (cant === 6) {
                b6.style.backgroundColor = '#2d5743';
                b6.style.color = '#F6EBCB';
                b12.style.backgroundColor = 'transparent';
                b12.style.color = '#2d5743';
            } else {
                b12.style.backgroundColor = '#2d5743';
                b12.style.color = '#F6EBCB';
                b6.style.backgroundColor = 'transparent';
                b6.style.color = '#2d5743';
            }
            renderizarGraficoTemperatura();
        }

        document.addEventListener('DOMContentLoaded', renderizarGraficoTemperatura);
    </script>
</x-app-layout>
