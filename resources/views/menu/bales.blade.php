<x-app-layout>
    @php
        $resolverTablaPaca = function (array $candidatas): ?string {
            foreach ($candidatas as $t) {
                if (\Illuminate\Support\Facades\Schema::hasTable($t)) {
                    return $t;
                }
            }
            return null;
        };

        $tBalePackagings = $resolverTablaPaca(['bale_packagings', 'bale_packaging']);
        $tBaleCompositions = $resolverTablaPaca(['bale_compositions', 'bale_composition']);
        $tBaleDryings = $resolverTablaPaca(['bale_dryings', 'bale_drying']);

        $packagingsCount = $tBalePackagings ? (int) \Illuminate\Support\Facades\DB::table($tBalePackagings)->count() : 0;
        $compositionsCount = $tBaleCompositions ? (int) \Illuminate\Support\Facades\DB::table($tBaleCompositions)->count() : 0;
        $baleDryingsCount = $tBaleDryings ? (int) \Illuminate\Support\Facades\DB::table($tBaleDryings)->count() : 0;

        $detectarColumnaPaca = function (?string $tabla, array $prioritarias, array $palabrasClave, $rows = null): ?string {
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

        $extraerFechaPaca = function ($row, array $cols): \Carbon\Carbon {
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

        $colsFechaPaca = ['packaging_date', 'drying_date', 'date_time', 'date', 'created_at', 'updated_at'];
        $priorPesoPaca = ['weight', 'bale_weight', 'net_weight', 'total_weight', 'gross_weight', 'final_weight', 'pounds', 'total_pounds', 'packed_pounds', 'libras', 'peso'];
        $kwPesoPaca = ['weight', 'pound', 'lb', 'kg', 'kilo', 'peso', 'libra', 'total', 'net', 'gross'];
        $priorBolsasPaca = ['bags', 'bags_count', 'bag_quantity', 'number_of_bags', 'total_bags', 'bolsas', 'quantity'];
        $kwBolsasPaca = ['bag', 'bolsa', 'qty', 'cant'];
        $priorCodPaca = ['bale_code', 'code', 'codigo', 'number', 'numero', 'lot_code', 'name'];

        $construirSeriePacas = function (?string $tabla, string $prefijo) use ($detectarColumnaPaca, $extraerFechaPaca, $colsFechaPaca, $priorPesoPaca, $kwPesoPaca, $priorBolsasPaca, $kwBolsasPaca, $priorCodPaca) {
            if (!$tabla) {
                return ['items' => collect(), 'total' => 0.0, 'unidad' => 'lb', 'colPeso' => null, 'colBolsas' => null, 'colCod' => null, 'rows' => collect()];
            }

            $rows = \Illuminate\Support\Facades\DB::table($tabla)->orderByDesc('id')->limit(120)->get();
            if ($rows->isEmpty()) {
                return ['items' => collect(), 'total' => 0.0, 'unidad' => 'lb', 'colPeso' => null, 'colBolsas' => null, 'colCod' => null, 'rows' => $rows];
            }

            $colPeso = $detectarColumnaPaca($tabla, $priorPesoPaca, $kwPesoPaca, $rows);
            $colBolsas = $detectarColumnaPaca($tabla, $priorBolsasPaca, $kwBolsasPaca, null);
            $colCod = $detectarColumnaPaca($tabla, $priorCodPaca, ['code', 'cod', 'num', 'paca', 'bale'], null);

            $totalPeso = $colPeso ? (float) \Illuminate\Support\Facades\DB::table($tabla)->sum($colPeso) : 0.0;
            $hayPesoPositivo = $rows->contains(fn ($r) => $colPeso && isset($r->$colPeso) && is_numeric($r->$colPeso) && (float) $r->$colPeso > 0);

            if ($hayPesoPositivo) {
                $items = $rows->map(function ($r) use ($colPeso, $colBolsas, $colCod, $prefijo, $extraerFechaPaca, $colsFechaPaca) {
                    $peso = isset($r->$colPeso) && is_numeric($r->$colPeso) ? (float) $r->$colPeso : 0.0;
                    $bolsas = ($colBolsas && isset($r->$colBolsas) && is_numeric($r->$colBolsas)) ? (float) $r->$colBolsas : 0.0;
                    $fec = $extraerFechaPaca($r, $colsFechaPaca);
                    $codigo = ($colCod && !empty($r->$colCod)) ? (string) $r->$colCod : ($prefijo . '-' . str_pad($r->id, 3, '0', STR_PAD_LEFT));
                    return [
                        'etiqueta' => $codigo,
                        'valor'    => round($peso, 2),
                        'bolsas'   => round($bolsas, 0),
                        'detalle'  => $fec->format('d/m/Y') . ' · ' . $codigo . ' · ' . number_format($peso, 2) . ' lb' . ($bolsas > 0 ? ' · ' . number_format($bolsas, 0) . ' bolsas' : ''),
                    ];
                })->values();

                return ['items' => $items, 'total' => $totalPeso, 'unidad' => 'lb', 'colPeso' => $colPeso, 'colBolsas' => $colBolsas, 'colCod' => $colCod, 'rows' => $rows];
            }

            $agrupados = $rows->groupBy(fn ($r) => $extraerFechaPaca($r, $colsFechaPaca)->format('Y-m-d'))
                ->map(function ($grupo, $fechaKey) {
                    $fec = \Carbon\Carbon::parse($fechaKey);
                    $cant = $grupo->count();
                    return [
                        'etiqueta' => $fec->format('d/m'),
                        'valor'    => $cant,
                        'bolsas'   => 0,
                        'detalle'  => $fec->format('d/m/Y') . ' · ' . $cant . ' registro(s) en empaque',
                    ];
                })->values();

            return ['items' => $agrupados, 'total' => (float) $rows->count(), 'unidad' => 'reg.', 'colPeso' => $colPeso, 'colBolsas' => $colBolsas, 'colCod' => $colCod, 'rows' => $rows];
        };

        $dataEmpaque = $construirSeriePacas($tBalePackagings, 'PACA');
        $dataComposicion = $construirSeriePacas($tBaleCompositions, 'COMP');
        $dataSecadoPaca = $construirSeriePacas($tBaleDryings, 'SEC');

        $totalPesoPacas = $dataEmpaque['unidad'] === 'lb' ? $dataEmpaque['total'] : 0.0;

        $ultimasPacas = $dataEmpaque['rows']->take(5)->map(function ($r) use ($dataEmpaque, $extraerFechaPaca, $colsFechaPaca) {
            $colP = $dataEmpaque['colPeso'];
            $colB = $dataEmpaque['colBolsas'];
            $colC = $dataEmpaque['colCod'];
            return (object) [
                'codigo' => ($colC && !empty($r->$colC)) ? (string) $r->$colC : ('PACA-' . str_pad($r->id, 3, '0', STR_PAD_LEFT)),
                'peso'   => ($colP && isset($r->$colP) && is_numeric($r->$colP)) ? (float) $r->$colP : 0.0,
                'bolsas' => ($colB && isset($r->$colB) && is_numeric($r->$colB)) ? (float) $r->$colB : 0.0,
                'estado' => (string) ($r->status ?? $r->observations ?? 'Empacada'),
                'fecha'  => $extraerFechaPaca($r, $colsFechaPaca)->format('d/m/Y'),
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
                    Área 05 · Empaque y Pacas
                </span>
            </div>

            <div class="rounded-3xl p-6 sm:p-8 border shadow-sm space-y-6" style="background-color: #2d5743; border-color: #234434;">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                    <div class="space-y-2">
                        <p class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                            Producto terminado y exportación
                        </p>
                        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                            Empaque y Pacas<span style="color: #C59B27;">.</span>
                        </h1>
                        <p class="text-sm sm:text-base max-w-2xl leading-relaxed" style="color: #F6EBCB;">
                            Registro final de empaque para exportación, composición de mezclas y control de secado de pacas armadas.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl border text-xs font-semibold self-start lg:self-auto"
                         style="background-color: rgba(246, 235, 203, 0.12); border-color: rgba(238, 220, 166, 0.35); color: #F6EBCB;">
                        <svg class="w-4 h-4" style="color: #EEDCA6;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>Control de empaque activo</span>
                    </div>
                </div>

                <div class="pt-6 border-t grid grid-cols-2 lg:grid-cols-4 gap-6" style="border-color: rgba(238, 220, 166, 0.25);">
                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                            </svg>
                            <span>Pacas empacadas</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($packagingsCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">pacas</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span>Peso total empacado</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ number_format($totalPesoPacas, 0, '.', ',') }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lb</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span>Composiciones</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($compositionsCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">mezclas</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Secados de pacas</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($baleDryingsCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">registros</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #2d5743;">Módulos de empaque y pacas</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">Elige una opción para administrar el cierre del producto terminado.</p>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-wider" style="color: #3A5A40;">
                        03 módulos conectados
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Empaque de Pacas</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Registro final, control de pesos, bolsas y empaque de producto terminado para exportación.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $packagingsCount }} pacas registradas
                            </div>
                        </div>
                        <a href="{{ route('bale_packagings.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Gestionar Empaque</span>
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
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 02</span>
                            </div>
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Composición de Pacas</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Control detallado de mezclas, clases de tabaco y proporciones que componen cada paca.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $compositionsCount }} composiciones registradas
                            </div>
                        </div>
                        <a href="{{ route('bale_compositions.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Ver Composición</span>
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
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Módulo 03</span>
                            </div>
                            <h3 class="text-xl font-bold" style="color: #2d5743;">Secado de Pacas</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Monitoreo térmico y control de seguimiento de secado para las pacas ya armadas.
                            </p>
                            <div class="pt-4 border-t text-xs mb-5 font-semibold" style="border-color: #D4C392; color: #2d5743;">
                                {{ $baleDryingsCount }} seguimientos registrados
                            </div>
                        </div>
                        <a href="{{ route('bale_dryings.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Control de Secado</span>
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
                            <span>Producción del área de pacas</span>
                        </h3>
                        <p id="subtituloGraficoPacas" class="text-xs mt-0.5" style="color: #3A5A40;">
                            Registros recientes · Empaque de pacas
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnPacaSerieEmpaque" onclick="cambiarSeriePacas('empaque')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Empaque
                            </button>
                            <button type="button" id="btnPacaSerieComp" onclick="cambiarSeriePacas('composicion')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Composición
                            </button>
                            <button type="button" id="btnPacaSerieSecado" onclick="cambiarSeriePacas('secado')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Secado
                            </button>
                        </div>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnPacaTipoBar" onclick="cambiarTipoChartPacas('bar')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Barras
                            </button>
                            <button type="button" id="btnPacaTipoLine" onclick="cambiarTipoChartPacas('line')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Línea
                            </button>
                        </div>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnPacaLim6" onclick="cambiarLimitePacas(6)"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                6
                            </button>
                            <button type="button" id="btnPacaLim12" onclick="cambiarLimitePacas(12)"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                12
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-baseline gap-2">
                    <span id="ultimoValorPaca" class="text-4xl font-bold" style="color: #2d5743;">0</span>
                    <span id="unidadValorPaca" class="text-xs" style="color: #3A5A40;">lb · Último registro</span>
                </div>

                <div style="position: relative; width: 100%; height: 280px;">
                    <canvas id="chartEmpaquePacas"></canvas>
                </div>

                <p id="detalleUltimaPaca" class="pt-3 border-t text-xs" style="border-color: #D4C392; color: #3A5A40;">
                    Sin registros disponibles todavía.
                </p>
            </div>

            <div class="rounded-3xl border shadow-sm overflow-hidden" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="p-6 flex items-center justify-between gap-4 border-b" style="border-color: #D4C392;">
                    <div>
                        <h3 class="text-lg font-bold" style="color: #2d5743;">Últimas pacas empacadas</h3>
                        <p class="text-xs mt-0.5" style="color: #3A5A40;">Resumen de producto terminado registrado en empaque final.</p>
                    </div>
                    <a href="{{ route('bale_packagings.index') }}"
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
                                <th class="py-3.5 px-6">Paca</th>
                                <th class="py-3.5 px-6">Peso</th>
                                <th class="py-3.5 px-6">Bolsas</th>
                                <th class="py-3.5 px-6">Estado</th>
                                <th class="py-3.5 px-6">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-xs" style="border-color: #D4C392; color: #2d5743;">
                            @forelse ($ultimasPacas as $paca)
                                <tr class="transition hover:bg-[#EEDCA6]/50">
                                    <td class="py-4 px-6 font-bold text-sm" style="color: #2d5743;">{{ $paca->codigo }}</td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold border" style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                            {{ number_format($paca->peso, 2) }} lb
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 font-semibold" style="color: #3A5A40;">
                                        {{ $paca->bolsas > 0 ? number_format($paca->bolsas, 0) : '—' }}
                                    </td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ \Illuminate\Support\Str::limit($paca->estado, 40) }}</td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ $paca->fecha }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 px-6 text-center text-xs" style="color: #8A7430;">
                                        Aún no hay pacas empacadas registradas.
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
                <span>Área 05 · Empaque y Pacas</span>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const seriesPacas = {
            empaque: {
                titulo: 'Empaque de pacas',
                unidad: {{ \Illuminate\Support\Js::from($dataEmpaque['unidad']) }},
                datos: {{ \Illuminate\Support\Js::from($dataEmpaque['items']) }}
            },
            composicion: {
                titulo: 'Composición de pacas',
                unidad: {{ \Illuminate\Support\Js::from($dataComposicion['unidad']) }},
                datos: {{ \Illuminate\Support\Js::from($dataComposicion['items']) }}
            },
            secado: {
                titulo: 'Secado de pacas',
                unidad: {{ \Illuminate\Support\Js::from($dataSecadoPaca['unidad']) }},
                datos: {{ \Illuminate\Support\Js::from($dataSecadoPaca['items']) }}
            }
        };

        let seriePacasActual = seriesPacas.empaque.datos.length > 0
            ? 'empaque'
            : (seriesPacas.composicion.datos.length > 0 ? 'composicion' : (seriesPacas.secado.datos.length > 0 ? 'secado' : 'empaque'));
        let tipoChartPacas = 'bar';
        let limitePacas = 6;
        let chartPacas = null;

        function marcarGrupoPacas(mapa, activo) {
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

        function renderizarChartPacas() {
            const serieObj = seriesPacas[seriePacasActual] || seriesPacas.empaque;
            const datos = (serieObj.datos || []).slice(0, limitePacas).reverse();
            const ultima = datos.length > 0 ? datos[datos.length - 1] : null;
            const unidad = serieObj.unidad || 'lb';

            document.getElementById('subtituloGraficoPacas').textContent = `Registros recientes · ${serieObj.titulo}`;
            document.getElementById('ultimoValorPaca').textContent = ultima
                ? Number(ultima.valor).toLocaleString('en-US', { maximumFractionDigits: 2 })
                : '0';
            document.getElementById('unidadValorPaca').textContent = `${unidad} · Último registro`;
            document.getElementById('detalleUltimaPaca').textContent = ultima
                ? ultima.detalle
                : `Sin registros disponibles en ${serieObj.titulo.toLowerCase()}.`;

            const canvas = document.getElementById('chartEmpaquePacas');
            if (!canvas) return;
            if (typeof Chart === 'undefined') {
                document.getElementById('detalleUltimaPaca').textContent = 'No se pudo cargar Chart.js. Verifica la conexión a internet.';
                return;
            }
            if (chartPacas) chartPacas.destroy();

            chartPacas = new Chart(canvas, {
                type: tipoChartPacas,
                data: {
                    labels: datos.length > 0 ? datos.map(d => d.etiqueta) : ['Sin datos'],
                    datasets: [{
                        label: `${serieObj.titulo} (${unidad})`,
                        data: datos.length > 0 ? datos.map(d => d.valor) : [0],
                        backgroundColor: tipoChartPacas === 'bar' ? 'rgba(45, 87, 67, 0.85)' : 'rgba(197, 155, 39, 0.25)',
                        hoverBackgroundColor: '#C59B27',
                        borderColor: '#2d5743',
                        pointBackgroundColor: '#C59B27',
                        pointBorderColor: '#2d5743',
                        pointRadius: 5,
                        borderWidth: 2,
                        borderRadius: 8,
                        fill: tipoChartPacas === 'line',
                        tension: 0.25,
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

        function cambiarSeriePacas(serie) {
            seriePacasActual = serie;
            marcarGrupoPacas({ empaque: 'btnPacaSerieEmpaque', composicion: 'btnPacaSerieComp', secado: 'btnPacaSerieSecado' }, serie);
            renderizarChartPacas();
        }

        function cambiarTipoChartPacas(tipo) {
            tipoChartPacas = tipo;
            marcarGrupoPacas({ bar: 'btnPacaTipoBar', line: 'btnPacaTipoLine' }, tipo);
            renderizarChartPacas();
        }

        function cambiarLimitePacas(lim) {
            limitePacas = lim;
            marcarGrupoPacas({ '6': 'btnPacaLim6', '12': 'btnPacaLim12' }, lim);
            renderizarChartPacas();
        }

        function iniciarPacasChart() {
            marcarGrupoPacas({ empaque: 'btnPacaSerieEmpaque', composicion: 'btnPacaSerieComp', secado: 'btnPacaSerieSecado' }, seriePacasActual);
            marcarGrupoPacas({ bar: 'btnPacaTipoBar', line: 'btnPacaTipoLine' }, tipoChartPacas);
            marcarGrupoPacas({ '6': 'btnPacaLim6', '12': 'btnPacaLim12' }, limitePacas);
            renderizarChartPacas();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', iniciarPacasChart);
        } else {
            iniciarPacasChart();
        }
    </script>
</x-app-layout>