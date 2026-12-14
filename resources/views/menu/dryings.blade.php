<x-app-layout>
    @php
        $resolverTabla = function (array $candidatas): ?string {
            foreach ($candidatas as $t) {
                if (\Illuminate\Support\Facades\Schema::hasTable($t)) {
                    return $t;
                }
            }
            return null;
        };

        $tDryingReceptions = $resolverTabla(['drying_receptions', 'drying_reception']);
        $tDrawersEntry = $resolverTabla(['drawers_entrys', 'drawers_entries', 'drawer_entries', 'drawer_entrys']);
        $tOvens = $resolverTabla(['oven_hornos', 'oven_horno', 'ovens', 'hornos']);
        $tExitDryings = $resolverTabla(['exit_dryings', 'exit_drying']);
        $tDryingClosures = $resolverTabla(['drying_closures', 'drying_closure']);

        $receptionsCount = $tDryingReceptions ? (int) \Illuminate\Support\Facades\DB::table($tDryingReceptions)->count() : 0;
        $drawersCount = $tDrawersEntry ? (int) \Illuminate\Support\Facades\DB::table($tDrawersEntry)->count() : 0;
        $ovensCount = $tOvens ? (int) \Illuminate\Support\Facades\DB::table($tOvens)->count() : 0;
        $exitsCount = $tExitDryings ? (int) \Illuminate\Support\Facades\DB::table($tExitDryings)->count() : 0;
        $closuresCount = $tDryingClosures ? (int) \Illuminate\Support\Facades\DB::table($tDryingClosures)->count() : 0;

        $detectarColumna = function (?string $tabla, array $prioritarias, array $palabrasClave, $rows = null): ?string {
            if (!$tabla) {
                return null;
            }
            try {
                $cols = \Illuminate\Support\Facades\Schema::getColumnListing($tabla);
            } catch (\Throwable $e) {
                return null;
            }

            foreach ($prioritarias as $p) {
                if (in_array($p, $cols, true)) {
                    return $p;
                }
            }

            $excluidas = ['id', 'created_at', 'updated_at', 'deleted_at'];
            foreach ($cols as $col) {
                $low = strtolower($col);
                if (in_array($low, $excluidas, true) || str_ends_with($low, '_id')) {
                    continue;
                }
                foreach ($palabrasClave as $kw) {
                    if (str_contains($low, $kw)) {
                        return $col;
                    }
                }
            }

            if ($rows && $rows->isNotEmpty()) {
                foreach ($cols as $col) {
                    $low = strtolower($col);
                    if (in_array($low, $excluidas, true) || str_ends_with($low, '_id')) {
                        continue;
                    }
                    foreach ($rows as $r) {
                        if (isset($r->$col) && is_numeric($r->$col) && (float) $r->$col > 0) {
                            return $col;
                        }
                    }
                }
            }

            return null;
        };

        $extraerFechaSec = function ($row, array $cols): \Carbon\Carbon {
            foreach ($cols as $col) {
                if (isset($row->$col) && !empty($row->$col)) {
                    try {
                        return \Carbon\Carbon::parse($row->$col);
                    } catch (\Throwable $e) {
                        continue;
                    }
                }
            }
            return now();
        };

        $colsFechaSecado = ['exit_date', 'reception_date', 'entry_date', 'closure_date', 'date_time', 'date', 'recorded_at', 'created_at', 'updated_at'];
        $priorPeso = ['final_weight', 'exit_weight', 'net_weight', 'total_weight', 'weight', 'pounds', 'total_pounds', 'exit_pounds', 'received_weight', 'pounds_received', 'initial_weight', 'remnant_weight', 'remnat_weight', 'quantity', 'libras', 'peso'];
        $kwPeso = ['weight', 'pound', 'lb', 'kg', 'kilo', 'peso', 'libra', 'cant', 'qty', 'total', 'net', 'gross', 'remn'];
        $priorHum = ['final_humidity', 'humidity', 'humidity_percentage', 'moisture', 'humedad'];
        $kwHum = ['hum', 'moist'];
        $priorCod = ['code', 'lot_code', 'codigo', 'number', 'numero', 'oven_code', 'name', 'nombre'];

        $construirSerieSecado = function (?string $tabla, string $prefijo, string $unidadDefault) use ($detectarColumna, $extraerFechaSec, $colsFechaSecado, $priorPeso, $kwPeso, $priorHum, $kwHum, $priorCod) {
            if (!$tabla) {
                return ['items' => collect(), 'total' => 0.0, 'unidad' => $unidadDefault, 'colPeso' => null, 'colHum' => null, 'rows' => collect()];
            }

            $rows = \Illuminate\Support\Facades\DB::table($tabla)->orderByDesc('id')->limit(120)->get();
            if ($rows->isEmpty()) {
                return ['items' => collect(), 'total' => 0.0, 'unidad' => $unidadDefault, 'colPeso' => null, 'colHum' => null, 'rows' => $rows];
            }

            $colPeso = $detectarColumna($tabla, $priorPeso, $kwPeso, $rows);
            $colHum = $detectarColumna($tabla, $priorHum, $kwHum, null);
            $colCod = $detectarColumna($tabla, $priorCod, ['code', 'cod', 'num', 'lot'], null);

            $totalPeso = $colPeso ? (float) \Illuminate\Support\Facades\DB::table($tabla)->sum($colPeso) : 0.0;
            $hayPesoPositivo = $rows->contains(fn ($r) => $colPeso && isset($r->$colPeso) && is_numeric($r->$colPeso) && (float) $r->$colPeso > 0);

            if ($hayPesoPositivo) {
                $items = $rows->map(function ($r) use ($colPeso, $colHum, $colCod, $prefijo, $extraerFechaSec, $colsFechaSecado) {
                    $val = isset($r->$colPeso) && is_numeric($r->$colPeso) ? (float) $r->$colPeso : 0.0;
                    $hum = ($colHum && isset($r->$colHum) && is_numeric($r->$colHum)) ? (float) $r->$colHum : 0.0;
                    $fec = $extraerFechaSec($r, $colsFechaSecado);
                    $cod = ($colCod && !empty($r->$colCod)) ? (string) $r->$colCod : ($prefijo . '-' . str_pad($r->id, 3, '0', STR_PAD_LEFT));
                    return [
                        'etiqueta' => $fec->format('d/m'),
                        'valor'    => round($val, 2),
                        'humedad'  => round($hum, 1),
                        'detalle'  => $fec->format('d/m/Y') . ' · ' . $cod . ' · ' . number_format($val, 2) . ' lb' . ($hum > 0 ? ' · ' . $hum . '% humedad' : ''),
                    ];
                })->values();

                return ['items' => $items, 'total' => $totalPeso, 'unidad' => 'lb', 'colPeso' => $colPeso, 'colHum' => $colHum, 'rows' => $rows];
            }

            $agrupados = $rows->groupBy(fn ($r) => $extraerFechaSec($r, $colsFechaSecado)->format('Y-m-d'))
                ->map(function ($grupo, $fechaKey) {
                    $fec = \Carbon\Carbon::parse($fechaKey);
                    $cant = $grupo->count();
                    return [
                        'etiqueta' => $fec->format('d/m'),
                        'valor'    => $cant,
                        'humedad'  => 0,
                        'detalle'  => $fec->format('d/m/Y') . ' · ' . $cant . ' registro(s) en secadero',
                    ];
                })->values();

            return ['items' => $agrupados, 'total' => (float) $rows->count(), 'unidad' => 'reg.', 'colPeso' => $colPeso, 'colHum' => $colHum, 'rows' => $rows];
        };

        $dataSalidas = $construirSerieSecado($tExitDryings, 'SAL', 'lb');
        $dataRecepciones = $construirSerieSecado($tDryingReceptions, 'REC', 'lb');
        $dataCajones = $construirSerieSecado($tDrawersEntry, 'CAJ', 'lb');

        $volumenHero = $dataSalidas['unidad'] === 'lb' && $dataSalidas['total'] > 0
            ? $dataSalidas['total']
            : ($dataRecepciones['unidad'] === 'lb' && $dataRecepciones['total'] > 0 ? $dataRecepciones['total'] : 0);

        $ultimasSalidas = $dataSalidas['rows']->take(5)->map(function ($r) use ($dataSalidas, $extraerFechaSec, $colsFechaSecado) {
            $colP = $dataSalidas['colPeso'];
            $colH = $dataSalidas['colHum'];
            return (object) [
                'codigo'  => $r->code ?? $r->lot_code ?? ('SAL-' . str_pad($r->id, 3, '0', STR_PAD_LEFT)),
                'peso'    => ($colP && isset($r->$colP) && is_numeric($r->$colP)) ? (float) $r->$colP : 0.0,
                'humedad' => ($colH && isset($r->$colH) && is_numeric($r->$colH)) ? (float) $r->$colH : 0.0,
                'nota'    => (string) ($r->observations ?? $r->notes ?? $r->status ?? 'Salida registrada'),
                'fecha'   => $extraerFechaSec($r, $colsFechaSecado)->format('d/m/Y'),
            ];
        });
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-7xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold inline-flex items-center gap-2 hover:underline" style="color: #2d5743;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Volver al Panel Principal</span>
                </a>

                <span class="px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full border inline-flex items-center gap-2"
                      style="background-color: #F6EBCB; border-color: #C59B27; color: #2d5743;">
                    <span class="w-2 h-2 rounded-full" style="background-color: #2d5743;"></span>
                    Área 04 · Secadero y Hornos
                </span>
            </div>

            <div class="rounded-3xl p-6 sm:p-8 border shadow-sm space-y-6" style="background-color: #2d5743; border-color: #234434;">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                    <div class="space-y-2">
                        <p class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                            Control térmico y humedad
                        </p>
                        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                            Área de Secadero<span style="color: #C59B27;">.</span>
                        </h1>
                        <p class="text-sm sm:text-base max-w-2xl leading-relaxed" style="color: #F6EBCB;">
                            Monitoreo de ingresos a hornos, entrada de cajones, salidas de secado y cierres operativos de la planta.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl border text-xs font-semibold self-start lg:self-auto"
                         style="background-color: rgba(246, 235, 203, 0.12); border-color: rgba(238, 220, 166, 0.35); color: #F6EBCB;">
                        <svg class="w-4 h-4" style="color: #EEDCA6;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"></path>
                        </svg>
                        <span>Proceso de secado activo</span>
                    </div>
                </div>

                <div class="pt-6 border-t grid grid-cols-2 lg:grid-cols-4 gap-6" style="border-color: rgba(238, 220, 166, 0.25);">
                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                            </svg>
                            <span>Recepciones de secado</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($receptionsCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">ingresos</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                            </svg>
                            <span>Hornos registrados</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($ovensCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">hornos</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Salidas registradas</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($exitsCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">salidas</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span>Volumen procesado</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ number_format($volumenHero, 0, '.', ',') }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lb</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #2d5743;">Módulos del área de secadero</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">Selecciona un módulo para gestionar el proceso de secado.</p>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-wider" style="color: #3A5A40;">
                        05 módulos conectados
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="rounded-3xl p-6 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 01</span>
                            </div>
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Recepción Secadero</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Registro y control de ingreso de hoja de tabaco al área de secado.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $receptionsCount }} recepciones registradas
                            </div>
                        </div>
                        <a href="{{ route('drying_receptions.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Gestionar Recepción</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 02</span>
                            </div>
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Entrada de Cajones</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Control de lotes y seguimiento de cajones ingresados al proceso térmico.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $drawersCount }} entradas de cajones
                            </div>
                        </div>
                        <a href="{{ route('drawers_entrys.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Ver Entrada de Cajones</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 03</span>
                            </div>
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Hornos Activos</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Monitoreo en tiempo real, capacidad y control operativo de los hornos en planta.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $ovensCount }} hornos en control
                            </div>
                        </div>
                        <a href="{{ route('oven_hornos.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Monitorear Hornos</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 04</span>
                            </div>
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Salida de Secado</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Registro de extracción, humedad final y despacho de producto hacia empaque.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $exitsCount }} salidas registradas
                            </div>
                        </div>
                        <a href="{{ route('exit_dryings.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Registrar Salidas</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 05</span>
                            </div>
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Cierre Secadero</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Consolidación de métricas, mermas y cierres operativos del área de secadero.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $closuresCount }} cierres completados
                            </div>
                        </div>
                        <a href="{{ route('drying_closures.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Gestionar Cierres</span>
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
                            <span>Movimiento operativo en secadero</span>
                        </h3>
                        <p id="subtituloGraficoSecado" class="text-xs mt-0.5" style="color: #3A5A40;">
                            Registros recientes · Salidas de secado
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnSecSalidas" onclick="cambiarSerieSecado('salidas')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Salidas
                            </button>
                            <button type="button" id="btnSecRecepciones" onclick="cambiarSerieSecado('recepciones')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Recepciones
                            </button>
                            <button type="button" id="btnSecCajones" onclick="cambiarSerieSecado('cajones')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Cajones
                            </button>
                        </div>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnSecLim6" onclick="cambiarLimiteSecado(6)"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                6 registros
                            </button>
                            <button type="button" id="btnSecLim12" onclick="cambiarLimiteSecado(12)"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                12 registros
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-baseline gap-2">
                    <span id="ultimoValorSecado" class="text-4xl font-bold" style="color: #2d5743;">0</span>
                    <span id="unidadValorSecado" class="text-xs" style="color: #3A5A40;">lb · Último registro</span>
                </div>

                <div style="position: relative; width: 100%; height: 280px;">
                    <canvas id="chartSecadero"></canvas>
                </div>

                <p id="detalleUltimoSecado" class="pt-3 border-t text-xs" style="border-color: #D4C392; color: #3A5A40;">
                    Sin registros de secado disponibles.
                </p>
            </div>

            <div class="rounded-3xl border shadow-sm overflow-hidden" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="p-6 flex items-center justify-between gap-4 border-b" style="border-color: #D4C392;">
                    <div>
                        <h3 class="text-lg font-bold" style="color: #2d5743;">Últimas salidas de secado</h3>
                        <p class="text-xs mt-0.5" style="color: #3A5A40;">Movimientos recientes listos para continuar hacia empaque.</p>
                    </div>
                    <a href="{{ route('exit_dryings.index') }}"
                       class="text-xs font-semibold inline-flex items-center gap-1.5 hover:underline"
                       style="color: #2d5743;">
                        <span>Ver todas</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs font-semibold border-b" style="background-color: #EEDCA6; border-color: #D4C392; color: #2d5743;">
                                <th class="py-3.5 px-6">Registro</th>
                                <th class="py-3.5 px-6">Peso</th>
                                <th class="py-3.5 px-6">Humedad</th>
                                <th class="py-3.5 px-6">Detalle</th>
                                <th class="py-3.5 px-6">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-xs" style="border-color: #D4C392; color: #2d5743;">
                            @forelse ($ultimasSalidas as $sal)
                                <tr class="transition hover:bg-[#EEDCA6]/50">
                                    <td class="py-4 px-6 font-bold text-sm" style="color: #2d5743;">{{ $sal->codigo }}</td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold border" style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                            {{ number_format($sal->peso, 2) }} lb
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 font-semibold" style="color: #3A5A40;">
                                        {{ $sal->humedad > 0 ? number_format($sal->humedad, 1) . ' %' : '—' }}
                                    </td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ \Illuminate\Support\Str::limit($sal->nota, 45) }}</td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ $sal->fecha }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 px-6 text-center text-xs" style="color: #8A7430;">
                                        Aún no hay salidas de secado registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-3.5 border-t text-xs" style="background-color: #F6EBCB; border-color: #D4C392; color: #3A5A40;">
                    Registros operativos del sistema · Base de datos DESPANIC S.A.
                </div>
            </div>

            <div class="pt-2 border-t flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs" style="border-color: #C59B27; color: #3A5A40;">
                <span>© {{ date('Y') }} DESPANIC S.A. · Trazabilidad Tabacalera</span>
                <span>Área 04 · Secadero y Hornos</span>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const seriesSecado = {
            salidas: {
                titulo: 'Salidas de secado',
                unidad: {{ \Illuminate\Support\Js::from($dataSalidas['unidad']) }},
                datos: {{ \Illuminate\Support\Js::from($dataSalidas['items']) }}
            },
            recepciones: {
                titulo: 'Recepciones de secado',
                unidad: {{ \Illuminate\Support\Js::from($dataRecepciones['unidad']) }},
                datos: {{ \Illuminate\Support\Js::from($dataRecepciones['items']) }}
            },
            cajones: {
                titulo: 'Entrada de cajones',
                unidad: {{ \Illuminate\Support\Js::from($dataCajones['unidad']) }},
                datos: {{ \Illuminate\Support\Js::from($dataCajones['items']) }}
            }
        };

        let serieSecActual = seriesSecado.salidas.datos.length > 0
            ? 'salidas'
            : (seriesSecado.recepciones.datos.length > 0 ? 'recepciones' : (seriesSecado.cajones.datos.length > 0 ? 'cajones' : 'salidas'));
        let limiteSecActual = 6;
        let chartSecadero = null;

        function marcarGrupoSecado(mapa, activo) {
            Object.entries(mapa).forEach(([clave, id]) => {
                const btn = document.getElementById(id);
                if (!btn) return;
                if (clave === String(activo)) {
                    btn.style.backgroundColor = '#2d5743';
                    btn.style.color = '#F6EBCB';
                } else {
                    btn.style.backgroundColor = 'transparent';
                    btn.style.color = '#2d5743';
                }
            });
        }

        function renderizarChartSecado() {
            const serieObj = seriesSecado[serieSecActual] || seriesSecado.salidas;
            const datos = (serieObj.datos || []).slice(0, limiteSecActual).reverse();
            const ultimo = datos.length > 0 ? datos[datos.length - 1] : null;
            const unidad = serieObj.unidad || 'lb';

            document.getElementById('subtituloGraficoSecado').textContent = `Registros recientes · ${serieObj.titulo}`;
            document.getElementById('ultimoValorSecado').textContent = ultimo
                ? Number(ultimo.valor).toLocaleString('en-US', { maximumFractionDigits: 2 })
                : '0';
            document.getElementById('unidadValorSecado').textContent = `${unidad} · Último registro`;
            document.getElementById('detalleUltimoSecado').textContent = ultimo
                ? ultimo.detalle
                : `Sin registros disponibles en ${serieObj.titulo.toLowerCase()}.`;

            const canvas = document.getElementById('chartSecadero');
            if (!canvas) return;
            if (typeof Chart === 'undefined') {
                document.getElementById('detalleUltimoSecado').textContent = 'No se pudo cargar Chart.js. Verifica la conexión a internet.';
                return;
            }
            if (chartSecadero) chartSecadero.destroy();

            chartSecadero = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: datos.length > 0 ? datos.map(d => d.etiqueta) : ['Sin datos'],
                    datasets: [{
                        label: `${serieObj.titulo} (${unidad})`,
                        data: datos.length > 0 ? datos.map(d => d.valor) : [0],
                        backgroundColor: 'rgba(45, 87, 67, 0.85)',
                        hoverBackgroundColor: '#C59B27',
                        borderColor: '#2d5743',
                        borderWidth: 1.5,
                        borderRadius: 8,
                        maxBarThickness: 44
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#2d5743',
                            titleColor: '#EEDCA6',
                            bodyColor: '#F6EBCB',
                            borderColor: '#C59B27',
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                label: ctx => ` ${Number(ctx.parsed.y || 0).toFixed(2)} ${unidad}`
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#3A5A40', font: { size: 11 } } },
                        y: { beginAtZero: true, grid: { color: '#D4C392' }, ticks: { color: '#3A5A40', font: { size: 11 }, callback: v => `${v} ${unidad}` } }
                    }
                }
            });
        }

        function cambiarSerieSecado(serie) {
            serieSecActual = serie;
            marcarGrupoSecado({ salidas: 'btnSecSalidas', recepciones: 'btnSecRecepciones', cajones: 'btnSecCajones' }, serie);
            renderizarChartSecado();
        }

        function cambiarLimiteSecado(lim) {
            limiteSecActual = lim;
            marcarGrupoSecado({ '6': 'btnSecLim6', '12': 'btnSecLim12' }, lim);
            renderizarChartSecado();
        }

        function iniciarSecaderoChart() {
            marcarGrupoSecado({ salidas: 'btnSecSalidas', recepciones: 'btnSecRecepciones', cajones: 'btnSecCajones' }, serieSecActual);
            marcarGrupoSecado({ '6': 'btnSecLim6', '12': 'btnSecLim12' }, limiteSecActual);
            renderizarChartSecado();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', iniciarSecaderoChart);
        } else {
            iniciarSecaderoChart();
        }
    </script>
</x-app-layout>
