<x-app-layout>
    @php
        $hasPrep     = \Illuminate\Support\Facades\Schema::hasTable('destemming_preparations');
        $hasEmp      = \Illuminate\Support\Facades\Schema::hasTable('employees');
        $hasDeliv    = \Illuminate\Support\Facades\Schema::hasTable('destemming_deliveries');
        $hasClasses  = \Illuminate\Support\Facades\Schema::hasTable('tobacco_classes');
        $hasDetailed = \Illuminate\Support\Facades\Schema::hasTable('detailed_destemmings');
        $hasDrawers  = \Illuminate\Support\Facades\Schema::hasTable('destemming_drawers');
        $hasVeins    = \Illuminate\Support\Facades\Schema::hasTable('vein_destemmings');
        $hasClosures = \Illuminate\Support\Facades\Schema::hasTable('destemming_closures');

        $prepCount     = $hasPrep     ? (int) \Illuminate\Support\Facades\DB::table('destemming_preparations')->count() : 0;
        $empCount      = $hasEmp      ? (int) \Illuminate\Support\Facades\DB::table('employees')->count() : 0;
        $delivCount    = $hasDeliv    ? (int) \Illuminate\Support\Facades\DB::table('destemming_deliveries')->count() : 0;
        $classCount    = $hasClasses  ? (int) \Illuminate\Support\Facades\DB::table('tobacco_classes')->count() : 0;
        $detailCount   = $hasDetailed ? (int) \Illuminate\Support\Facades\DB::table('detailed_destemmings')->count() : 0;
        $drawerCount   = $hasDrawers  ? (int) \Illuminate\Support\Facades\DB::table('destemming_drawers')->count() : 0;
        $veinCount     = $hasVeins    ? (int) \Illuminate\Support\Facades\DB::table('vein_destemmings')->count() : 0;
        $closureCount  = $hasClosures ? (int) \Illuminate\Support\Facades\DB::table('destemming_closures')->count() : 0;

        $sumarColumna = function (string $tabla, bool $existe, array $candidatos): float {
            if (!$existe) return 0.0;
            foreach ($candidatos as $col) {
                if (\Illuminate\Support\Facades\Schema::hasColumn($tabla, $col)) {
                    return (float) \Illuminate\Support\Facades\DB::table($tabla)->sum($col);
                }
            }
            return 0.0;
        };

        $extraerValor = function ($row, array $candidatos): float {
            foreach ($candidatos as $col) {
                if (isset($row->$col) && is_numeric($row->$col)) {
                    return (float) $row->$col;
                }
            }
            return 0.0;
        };

        $extraerFecha = function ($row, array $candidatos): \Carbon\Carbon {
            foreach ($candidatos as $col) {
                if (!empty($row->$col)) {
                    try {
                        return \Carbon\Carbon::parse($row->$col);
                    } catch (\Throwable $e) {
                        continue;
                    }
                }
            }
            return now();
        };

        $colsPesoEntrega = ['pounds_delivered', 'delivered_pounds', 'pounds', 'weight', 'total_pounds', 'net_weight', 'quantity', 'libras', 'peso'];
        $colsPesoDetalle = ['leaf_pounds', 'clean_pounds', 'detailed_pounds', 'pounds', 'weight', 'total_pounds', 'net_weight', 'quantity', 'libras', 'peso'];
        $colsPesoVena    = ['vein_pounds', 'vein_weight', 'pounds', 'weight', 'total_pounds', 'waste_pounds', 'quantity', 'libras', 'peso'];
        $colsFecha       = ['delivery_date', 'closure_date', 'date_time', 'date', 'recorded_at', 'created_at'];

        $totalEntregadoLbs = $sumarColumna('destemming_deliveries', $hasDeliv, $colsPesoEntrega);
        $totalDetalladoLbs = $sumarColumna('detailed_destemmings', $hasDetailed, $colsPesoDetalle);
        $totalVenasLbs     = $sumarColumna('vein_destemmings', $hasVeins, $colsPesoVena);

        $baseRendimiento = ($totalDetalladoLbs + $totalVenasLbs) > 0
            ? ($totalDetalladoLbs + $totalVenasLbs)
            : $totalEntregadoLbs;

        $rendimientoPct = $baseRendimiento > 0
            ? min(100, round(($totalDetalladoLbs / $baseRendimiento) * 100, 1))
            : 0;

        $employeesMap = $hasEmp
            ? \Illuminate\Support\Facades\DB::table('employees')->get()->keyBy('id')
            : collect();

        $classesList = $hasClasses
            ? \Illuminate\Support\Facades\DB::table('tobacco_classes')->orderBy('id')->get()
            : collect();

        $classesMap = $classesList->keyBy('id');

        $resolverEmpleado = function ($row) use ($employeesMap): string {
            $emp = isset($row->employee_id) ? $employeesMap->get($row->employee_id) : null;
            if ($emp) {
                if (!empty($emp->full_name)) return trim((string) $emp->full_name);
                if (!empty($emp->name)) return trim((string) $emp->name);
                $combinado = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                if ($combinado !== '') return $combinado;
                return 'Operario #' . $emp->id;
            }
            if (!empty($row->employee_name)) return trim((string) $row->employee_name);
            return isset($row->employee_id) ? ('Operario #' . $row->employee_id) : 'Sin asignar';
        };

        $resolverClase = function ($row) use ($classesMap): string {
            $classId = $row->tobacco_class_id ?? $row->class_id ?? null;
            $cls = $classId ? $classesMap->get($classId) : null;
            if ($cls) {
                return trim((string) ($cls->name ?? $cls->class_name ?? $cls->code ?? ('Clase #' . $cls->id)));
            }
            if (!empty($row->tobacco_class)) return trim((string) $row->tobacco_class);
            if (!empty($row->class_name)) return trim((string) $row->class_name);
            return 'Sin clasificar';
        };

        $delivRows   = $hasDeliv    ? \Illuminate\Support\Facades\DB::table('destemming_deliveries')->orderByDesc('id')->limit(150)->get() : collect();
        $detailRows  = $hasDetailed ? \Illuminate\Support\Facades\DB::table('detailed_destemmings')->orderByDesc('id')->limit(150)->get() : collect();
        $veinRows    = $hasVeins    ? \Illuminate\Support\Facades\DB::table('vein_destemmings')->orderByDesc('id')->limit(150)->get() : collect();
        $closureRows = $hasClosures ? \Illuminate\Support\Facades\DB::table('destemming_closures')->orderByDesc('id')->limit(5)->get() : collect();

        $serieEntregas = $delivRows->map(function ($r) use ($extraerValor, $extraerFecha, $resolverEmpleado, $colsPesoEntrega, $colsFecha) {
            $val = $extraerValor($r, $colsPesoEntrega);
            $fec = $extraerFecha($r, $colsFecha);
            return [
                'fecha'   => $fec->format('d/m'),
                'valor'   => round($val, 2),
                'detalle' => $fec->format('d/m/Y') . ' · ' . $resolverEmpleado($r) . ' · ' . number_format($val, 2) . ' lb',
            ];
        })->values();

        $serieDetallado = $detailRows->map(function ($r) use ($extraerValor, $extraerFecha, $resolverClase, $colsPesoDetalle, $colsFecha) {
            $val = $extraerValor($r, $colsPesoDetalle);
            $fec = $extraerFecha($r, $colsFecha);
            return [
                'fecha'   => $fec->format('d/m'),
                'valor'   => round($val, 2),
                'detalle' => $fec->format('d/m/Y') . ' · ' . $resolverClase($r) . ' · ' . number_format($val, 2) . ' lb',
            ];
        })->values();

        $serieVenas = $veinRows->map(function ($r) use ($extraerValor, $extraerFecha, $colsPesoVena, $colsFecha) {
            $val = $extraerValor($r, $colsPesoVena);
            $fec = $extraerFecha($r, $colsFecha);
            return [
                'fecha'   => $fec->format('d/m'),
                'valor'   => round($val, 2),
                'detalle' => $fec->format('d/m/Y') . ' · Registro #' . $r->id . ' · ' . number_format($val, 2) . ' lb de vena',
            ];
        })->values();

        $paletaClases = ['#2d5743', '#C59B27', '#8A5A10', '#4F775C', '#3A5A40', '#A58122', '#6B8E78', '#704B1B'];
        $acumuladoClases = [];

        foreach ($classesList as $cls) {
            $nombreCls = trim((string) ($cls->name ?? $cls->class_name ?? $cls->code ?? ('Clase #' . $cls->id)));
            if ($nombreCls !== '') {
                $acumuladoClases[$nombreCls] = 0.0;
            }
        }

        $todosDetallados = $hasDetailed ? \Illuminate\Support\Facades\DB::table('detailed_destemmings')->get() : collect();
        $fuenteHojaClase = $todosDetallados;
        $colsPesoHojaClase = $colsPesoDetalle;

        if ($fuenteHojaClase->isEmpty() && $hasDrawers) {
            $fuenteHojaClase = \Illuminate\Support\Facades\DB::table('destemming_drawers')->get();
            $colsPesoHojaClase = $colsPesoDetalle;
        }
        if ($fuenteHojaClase->isEmpty() && $hasDeliv) {
            $fuenteHojaClase = \Illuminate\Support\Facades\DB::table('destemming_deliveries')->get();
            $colsPesoHojaClase = $colsPesoEntrega;
        }

        foreach ($fuenteHojaClase as $reg) {
            $pesoReg = $extraerValor($reg, $colsPesoHojaClase);
            if ($pesoReg <= 0) continue;
            $nombreCls = $resolverClase($reg);
            if (!array_key_exists($nombreCls, $acumuladoClases)) {
                $acumuladoClases[$nombreCls] = 0.0;
            }
            $acumuladoClases[$nombreCls] += $pesoReg;
        }

        if (empty($acumuladoClases)) {
            $acumuladoClases = [
                'Seco' => 0.0,
                'Viso' => 0.0,
                'Ligero' => 0.0,
                'Picadura' => 0.0,
            ];
        }

        $hojaPorClase = collect($acumuladoClases)
            ->map(function ($libras, $nombre) {
                return [
                    'clase'  => $nombre,
                    'libras' => round((float) $libras, 2),
                ];
            })
            ->sortByDesc('libras')
            ->values()
            ->map(function ($item, $idx) use ($paletaClases) {
                $item['color'] = $paletaClases[$idx % count($paletaClases)];
                return $item;
            });

        $totalHojaClases = round((float) $hojaPorClase->sum('libras'), 2);

        $distribucionClases = $hojaPorClase
            ->filter(fn($item) => $item['libras'] > 0)
            ->map(fn($item) => ['clase' => $item['clase'], 'total' => $item['libras']])
            ->take(6)
            ->values();

        $topOperarios = $delivRows
            ->groupBy(fn($r) => $resolverEmpleado($r))
            ->map(function ($items, $nombre) use ($extraerValor, $colsPesoEntrega) {
                return [
                    'nombre'   => $nombre,
                    'entregas' => $items->count(),
                    'libras'   => round($items->sum(fn($r) => $extraerValor($r, $colsPesoEntrega)), 2),
                ];
            })
            ->sortByDesc('libras')
            ->take(6)
            ->values();

        $ultimasEntregas = $delivRows->take(5)->map(function ($r) use ($extraerValor, $extraerFecha, $resolverEmpleado, $colsPesoEntrega, $colsFecha) {
            return (object) [
                'id'       => $r->id,
                'operario' => $resolverEmpleado($r),
                'libras'   => $extraerValor($r, $colsPesoEntrega),
                'fecha'    => $extraerFecha($r, $colsFecha)->format('d/m/Y'),
                'nota'     => (string) ($r->observations ?? $r->notes ?? $r->status ?? 'Entrega registrada'),
            ];
        });

        $ultimosCierres = $closureRows->map(function ($r) use ($extraerValor, $extraerFecha, $colsFecha) {
            $pesoCierre = $extraerValor($r, ['total_pounds', 'total_weight', 'final_weight', 'pounds', 'weight', 'net_weight', 'leaf_pounds']);
            return (object) [
                'id'     => $r->id,
                'codigo' => $r->code ?? ('CIE-' . str_pad($r->id, 3, '0', STR_PAD_LEFT)),
                'libras' => $pesoCierre,
                'fecha'  => $extraerFecha($r, $colsFecha)->format('d/m/Y'),
                'estado' => (string) ($r->status ?? $r->observations ?? 'Cerrado'),
            ];
        });
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-7xl mx-auto space-y-6">

            <!-- Barra superior -->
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
                    Área 03 · Despalillo
                </span>
            </div>

            <!-- Hero principal -->
            <div class="rounded-3xl p-6 sm:p-8 border shadow-sm space-y-6" style="background-color: #2d5743; border-color: #234434;">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                    <div class="space-y-2">
                        <p class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                            Precisión, rendimiento y clasificación
                        </p>
                        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                            Área de Despalillo<span style="color: #C59B27;">.</span>
                        </h1>
                        <p class="text-sm sm:text-base max-w-2xl leading-relaxed" style="color: #F6EBCB;">
                            Supervisa la preparación de la hoja, el rendimiento por operario, la clasificación del tabaco, el control de venas y el cierre diario de planta.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl border text-xs font-semibold self-start lg:self-auto"
                         style="background-color: rgba(246, 235, 203, 0.12); border-color: rgba(238, 220, 166, 0.35); color: #F6EBCB;">
                        <svg class="w-4 h-4" style="color: #EEDCA6;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Control de rendimiento activo</span>
                    </div>
                </div>

                <!-- 4 KPIs -->
                <div class="pt-6 border-t grid grid-cols-2 lg:grid-cols-4 gap-6" style="border-color: rgba(238, 220, 166, 0.25);">
                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Operarios registrados</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($empCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">empleados</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span>Tabaco entregado</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ number_format($totalEntregadoLbs, 0, '.', ',') }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lb</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Tabaco detallado</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ number_format($totalDetalladoLbs, 0, '.', ',') }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lb</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            <span>Rendimiento hoja limpia</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ $rendimientoPct }}<span class="text-lg font-semibold" style="color: #C59B27;">%</span>
                            <span class="text-xs font-normal" style="color: #EEDCA6;">· {{ number_format($totalVenasLbs, 0, '.', ',') }} lb vena</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Grid de los 8 módulos (paleta Despánic #F6EBCB / #2d5743 / #C59B27, clic directo sin botones) -->
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #2d5743;">Módulos del área de despalillo</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">Presiona directamente sobre cualquier tarjeta para abrir su tabla.</p>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-wider" style="color: #3A5A40;">
                        08 módulos activos
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- 1. Preparaciones -->
                    <a href="{{ route('destemming_preparations.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <circle cx="6" cy="6" r="2.5"></circle>
                                        <circle cx="6" cy="18" r="2.5"></circle>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 4L8.12 15.88M14.47 14.48L20 20M8.12 8.12L12 12"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Operación</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Preparaciones</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Acondiciona las hojas y organiza el inicio de cada proceso.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ $prepCount }} {{ $prepCount === 1 ? 'preparación abierta' : 'preparaciones abiertas' }}</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                    <!-- 2. Empleados -->
                    <a href="{{ route('employees.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Catálogos</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Empleados</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Administra operarios, mesas y asignaciones de trabajo.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ $empCount }} {{ $empCount === 1 ? 'operario activo' : 'operarios activos' }}</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                    <!-- 3. Entregas -->
                    <a href="{{ route('destemming_deliveries.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Operación</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Entregas</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Registra la hoja y las venas recibidas por cada operario.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ number_format($totalEntregadoLbs, 0, '.', ',') }} lb de hoja recibida</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                    <!-- 4. Clases de Tabaco -->
                    <a href="{{ route('tobacco_classes.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Catálogos</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Clases de Tabaco</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Consulta tipos, cortes y clasificación de la materia prima.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ $classCount }} {{ $classCount === 1 ? 'clase de referencia' : 'clases de referencia' }}</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                    <!-- 5. Detallado -->
                    <a href="{{ route('detailed_destemmings.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Control</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Detallado</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Revisa pesos, rendimientos y el balance de cada preparación.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ $rendimientoPct }}% de hoja sobre entrada</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                    <!-- 6. Gavetas -->
                    <a href="{{ route('destemming_drawers.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Operación</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Gavetas</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Ubica la hoja despalillada y controla su asignación.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ $drawerCount }} {{ $drawerCount === 1 ? 'gaveta con hoja' : 'gavetas con hoja' }}</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                    <!-- 7. Venas -->
                    <a href="{{ route('vein_destemmings.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 20V4m0 12l-5-4m5 4l5-4m-5-2l-4-3m4 3l4-3"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Control</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Venas</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Consulta el peso y la procedencia de las venas recuperadas.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ number_format($totalVenasLbs, 0, '.', ',') }} lb recuperadas</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                    <!-- 8. Cierres -->
                    <a href="{{ route('destemming_closures.index') }}"
                       class="group flex flex-col justify-between rounded-3xl p-6 sm:p-7 border shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#2d5743]"
                       style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">Control</span>
                            </div>
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Cierres</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Verifica los resultados finales y completa el cierre del área.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ $closureCount }} {{ $closureCount === 1 ? 'preparación cerrada' : 'preparaciones cerradas' }}</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

                </div>
            </div>

            <!-- Gráfico: Hoja por clase de tabaco (paleta Despánic #F6EBCB / #EEDCA6 / #2d5743) -->
            <div class="rounded-3xl p-6 sm:p-8 border shadow-sm space-y-6" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">
                            Hoja por clase de tabaco
                        </h3>
                        <p id="subtituloHojaClase" class="text-sm mt-0.5" style="color: #3A5A40;">
                            Distribución de la producción clasificada.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <button type="button"
                                id="btnResetHojaClase"
                                onclick="seleccionarHojaClase(null)"
                                style="display: none; background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;"
                                class="px-3 py-1.5 rounded-xl border text-xs font-semibold transition hover:opacity-90">
                            Ver todas
                        </button>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnUnidadLb" onclick="cambiarUnidadHojaClase('lb')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Libras
                            </button>
                            <button type="button" id="btnUnidadPct" onclick="cambiarUnidadHojaClase('pct')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Porcentaje
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-8">
                    <div class="md:col-span-4 flex justify-center">
                        <div class="relative w-56 h-56 sm:w-64 sm:h-64 flex items-center justify-center">
                            <canvas id="chartHojaPorClase"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center px-4">
                                <span id="centroHojaClaseValor" class="text-4xl font-bold tracking-tight" style="color: #2d5743;">
                                    {{ fmod($totalHojaClases, 1) == 0 ? number_format($totalHojaClases, 0) : number_format($totalHojaClases, 1) }}
                                </span>
                                <span id="centroHojaClaseLabel" class="text-xs font-medium mt-0.5" style="color: #3A5A40;">
                                    lb de hoja
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-8 space-y-2.5" id="listaHojaPorClase">
                        @foreach ($hojaPorClase as $idx => $itemClase)
                            @php
                                $pctItem = $totalHojaClases > 0 ? round(($itemClase['libras'] / $totalHojaClases) * 100, 1) : 0;
                                $valorFmt = fmod($itemClase['libras'], 1) == 0
                                    ? number_format($itemClase['libras'], 0)
                                    : number_format($itemClase['libras'], 1);
                            @endphp
                            <div class="fila-hoja-clase flex items-center justify-between px-4 py-3 rounded-2xl cursor-pointer transition-all duration-150 border"
                                 style="background-color: #EEDCA6; border-color: #D4C392;"
                                 data-index="{{ $idx }}"
                                 onmouseenter="previsualizarHojaClase({{ $idx }})"
                                 onmouseleave="restaurarHojaClase()"
                                 onclick="seleccionarHojaClase({{ $idx }})">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $itemClase['color'] }};"></span>
                                    <span class="text-sm sm:text-base font-semibold truncate" style="color: #2d5743;">
                                        {{ $itemClase['clase'] }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <span class="text-xs font-semibold hidden sm:inline" style="color: #3A5A40;">
                                        {{ $pctItem }}%
                                    </span>
                                    <span class="valor-hoja-clase text-sm sm:text-base font-bold tabular-nums"
                                          data-lb="{{ $valorFmt }} lb"
                                          data-pct="{{ $pctItem }}%"
                                          style="color: #2d5743;">
                                        {{ $valorFmt }} lb
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Gráfico 1: Evolución de Producción -->
            <div class="rounded-3xl p-6 sm:p-8 border shadow-sm space-y-6" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold flex items-center gap-2" style="color: #2d5743;">
                            <svg class="w-5 h-5" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            <span>Evolución de producción en despalillo</span>
                        </h3>
                        <p id="subtituloProduccion" class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">
                            Flujo reciente de libras · Entregas
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnSerieEntregas" onclick="cambiarSerieProd('entregas')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Entregas
                            </button>
                            <button type="button" id="btnSerieDetallado" onclick="cambiarSerieProd('detallado')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Detallado
                            </button>
                            <button type="button" id="btnSerieVenas" onclick="cambiarSerieProd('venas')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Venas
                            </button>
                            <button type="button" id="btnSerieComparativa" onclick="cambiarSerieProd('comparativa')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Comparativa
                            </button>
                        </div>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnTipoLine" onclick="cambiarTipoGraficoProd('line')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Línea
                            </button>
                            <button type="button" id="btnTipoBar" onclick="cambiarTipoGraficoProd('bar')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Barras
                            </button>
                        </div>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnLim6" onclick="cambiarLimiteProd(6)"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                6
                            </button>
                            <button type="button" id="btnLim12" onclick="cambiarLimiteProd(12)"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                12
                            </button>
                            <button type="button" id="btnLim20" onclick="cambiarLimiteProd(20)"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                20
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="rounded-2xl px-4 py-3 border" style="background-color: #EEDCA6; border-color: #C59B27;">
                        <p class="text-[11px] font-semibold uppercase tracking-wider" style="color: #3A5A40;">Último registro</p>
                        <p id="statUltimoProd" class="text-xl sm:text-2xl font-bold mt-0.5" style="color: #2d5743;">0.00 lb</p>
                    </div>
                    <div class="rounded-2xl px-4 py-3 border" style="background-color: #EEDCA6; border-color: #C59B27;">
                        <p class="text-[11px] font-semibold uppercase tracking-wider" style="color: #3A5A40;">Total en vista</p>
                        <p id="statTotalProd" class="text-xl sm:text-2xl font-bold mt-0.5" style="color: #2d5743;">0.00 lb</p>
                    </div>
                    <div class="rounded-2xl px-4 py-3 border" style="background-color: #EEDCA6; border-color: #C59B27;">
                        <p class="text-[11px] font-semibold uppercase tracking-wider" style="color: #3A5A40;">Promedio</p>
                        <p id="statPromedioProd" class="text-xl sm:text-2xl font-bold mt-0.5" style="color: #2d5743;">0.00 lb</p>
                    </div>
                    <div class="rounded-2xl px-4 py-3 border" style="background-color: #EEDCA6; border-color: #C59B27;">
                        <p class="text-[11px] font-semibold uppercase tracking-wider" style="color: #3A5A40;">Pico máximo</p>
                        <p id="statMaxProd" class="text-xl sm:text-2xl font-bold mt-0.5" style="color: #2d5743;">0.00 lb</p>
                    </div>
                </div>

                <div class="h-80 sm:h-96">
                    <canvas id="chartProduccionDespalillo"></canvas>
                </div>

                <p id="detalleUltimaProd" class="pt-3 border-t text-xs" style="border-color: #D4C392; color: #3A5A40;">
                    Sin registros recientes en esta categoría.
                </p>
            </div>

            <!-- Fila de 2 Gráficos Grandes -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between space-y-5" style="background-color: #F6EBCB; border-color: #D4C392;">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold" style="color: #2d5743;">Balance hoja vs. vena</h3>
                            <p id="subtituloDona" class="text-xs mt-0.5" style="color: #3A5A40;">Proporción de rendimiento en planta</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                                <button type="button" id="btnModoBalance" onclick="cambiarModoDona('balance')"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                        style="background-color: #2d5743; color: #F6EBCB;">
                                    Hoja / Vena
                                </button>
                                <button type="button" id="btnModoClases" onclick="cambiarModoDona('clases')"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                        style="color: #2d5743;">
                                    Por Clase
                                </button>
                            </div>

                            <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                                <button type="button" id="btnVistaDona" onclick="cambiarVistaDona('doughnut')"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                        style="background-color: #2d5743; color: #F6EBCB;">
                                    Dona
                                </button>
                                <button type="button" id="btnVistaBarraDona" onclick="cambiarVistaDona('bar')"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                        style="color: #2d5743;">
                                    Barras
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="relative h-80 flex items-center justify-center">
                        <canvas id="chartDistribucionDespalillo"></canvas>
                        <div id="centroDona" class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span id="porcentajeCentroDona" class="text-3xl font-bold" style="color: #2d5743;">{{ $rendimientoPct }}%</span>
                            <span id="textoCentroDona" class="text-xs font-medium" style="color: #3A5A40;">Rendimiento</span>
                        </div>
                    </div>

                    <div id="leyendaDona" class="pt-4 border-t grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs" style="border-color: #D4C392; color: #2d5743;"></div>
                </div>

                <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between space-y-5" style="background-color: #F6EBCB; border-color: #D4C392;">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold" style="color: #2d5743;">Rendimiento por operario</h3>
                            <p id="subtituloOperarios" class="text-xs mt-0.5" style="color: #3A5A40;">Top 6 por volumen entregado reciente</p>
                        </div>

                        <div class="inline-flex p-1 rounded-xl border self-start" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnOpLibras" onclick="cambiarMetricaOperario('libras')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Libras
                            </button>
                            <button type="button" id="btnOpEntregas" onclick="cambiarMetricaOperario('entregas')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Entregas
                            </button>
                        </div>
                    </div>

                    <div class="h-80 cursor-pointer" onclick="window.location='{{ route('employees.index') }}'" title="Presiona para abrir Empleados">
                        <canvas id="chartOperariosDespalillo"></canvas>
                    </div>

                    <div class="pt-4 border-t flex items-center justify-between text-xs" style="border-color: #D4C392; color: #3A5A40;">
                        <span>Haz clic en el gráfico para abrir el listado de operarios</span>
                        <span class="font-bold" style="color: #2d5743;">{{ $empCount }} registrados</span>
                    </div>
                </div>

            </div>

            <!-- Bitácora rápida (clic directo sobre la tabla) -->
            <div class="rounded-3xl border shadow-sm overflow-hidden" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b" style="border-color: #D4C392;">
                    <div>
                        <h3 class="text-lg font-bold" style="color: #2d5743;">Actividad reciente del área</h3>
                        <p class="text-xs mt-0.5" style="color: #3A5A40;">Últimos 5 movimientos · Presiona encima de la tabla para abrir el módulo completo.</p>
                    </div>

                    <div class="inline-flex p-1 rounded-xl border self-start sm:self-auto" style="background-color: #EEDCA6; border-color: #C59B27;">
                        <button type="button" id="tabBtnEntregas" onclick="cambiarTabBitacora('entregas')"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Entregas
                        </button>
                        <button type="button" id="tabBtnCierres" onclick="cambiarTabBitacora('cierres')"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                style="color: #2d5743;">
                            Cierres
                        </button>
                    </div>
                </div>

                <div id="panelTabEntregas"
                     onclick="window.location='{{ route('destemming_deliveries.index') }}'"
                     class="overflow-x-auto cursor-pointer"
                     title="Presiona para entrar a Entregas">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs font-semibold border-b" style="background-color: #EEDCA6; border-color: #D4C392; color: #2d5743;">
                                <th class="py-3.5 px-6">Operario</th>
                                <th class="py-3.5 px-6">Peso</th>
                                <th class="py-3.5 px-6">Detalle</th>
                                <th class="py-3.5 px-6">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-xs" style="border-color: #D4C392; color: #2d5743;">
                            @forelse ($ultimasEntregas as $ent)
                                <tr class="transition hover:bg-[#EEDCA6]/70">
                                    <td class="py-4 px-6 font-bold">{{ $ent->operario }}</td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold border" style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                            {{ number_format($ent->libras, 2) }} lb
                                        </span>
                                    </td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ \Illuminate\Support\Str::limit($ent->nota, 45) }}</td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ $ent->fecha }}</td>
                                </tr>
                            @empty
                                <tr class="transition hover:bg-[#EEDCA6]/50">
                                    <td colspan="4" class="py-8 px-6 text-center text-xs" style="color: #8A7430;">
                                        Aún no hay entregas registradas. Presiona aquí para registrar la primera.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="panelTabCierres"
                     onclick="window.location='{{ route('destemming_closures.index') }}'"
                     class="overflow-x-auto cursor-pointer"
                     style="display: none;"
                     title="Presiona para entrar a Cierres">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs font-semibold border-b" style="background-color: #EEDCA6; border-color: #D4C392; color: #2d5743;">
                                <th class="py-3.5 px-6">Cierre</th>
                                <th class="py-3.5 px-6">Volumen</th>
                                <th class="py-3.5 px-6">Estado / Nota</th>
                                <th class="py-3.5 px-6">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-xs" style="border-color: #D4C392; color: #2d5743;">
                            @forelse ($ultimosCierres as $cie)
                                <tr class="transition hover:bg-[#EEDCA6]/70">
                                    <td class="py-4 px-6 font-bold">{{ $cie->codigo }}</td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold border" style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                            {{ number_format($cie->libras, 2) }} lb
                                        </span>
                                    </td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ \Illuminate\Support\Str::limit($cie->estado, 45) }}</td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">{{ $cie->fecha }}</td>
                                </tr>
                            @empty
                                <tr class="transition hover:bg-[#EEDCA6]/50">
                                    <td colspan="4" class="py-8 px-6 text-center text-xs" style="color: #8A7430;">
                                        Aún no hay cierres registrados. Presiona aquí para gestionar cierres.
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

            <!-- Pie de página -->
            <div class="pt-2 border-t flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs" style="border-color: #C59B27; color: #3A5A40;">
                <span>© {{ date('Y') }} DESPANIC S.A. · Trazabilidad Tabacalera</span>
                <span>Área 03 · Despalillo</span>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const datosHojaPorClase = {{ \Illuminate\Support\Js::from($hojaPorClase) }};
        const totalHojaClasesNum = {{ round($totalHojaClases, 2) }};

        const seriesDespalillo = {
            entregas:  {{ \Illuminate\Support\Js::from($serieEntregas) }},
            detallado: {{ \Illuminate\Support\Js::from($serieDetallado) }},
            venas:     {{ \Illuminate\Support\Js::from($serieVenas) }}
        };

        const etiquetasSerie = {
            entregas:    { titulo: 'Entregas',  color: '#2d5743', fondo: 'rgba(45, 87, 67, 0.22)' },
            detallado:   { titulo: 'Detallado', color: '#3A5A40', fondo: 'rgba(197, 155, 39, 0.28)' },
            venas:       { titulo: 'Venas',     color: '#8A5A10', fondo: 'rgba(138, 90, 16, 0.24)' },
            comparativa: { titulo: 'Comparativa General', color: '#2d5743', fondo: 'rgba(45, 87, 67, 0.18)' }
        };

        const datosBalance = {
            hoja: {{ round($totalDetalladoLbs, 2) }},
            vena: {{ round($totalVenasLbs, 2) }},
            rendimiento: {{ $rendimientoPct }}
        };

        const datosClases = {{ \Illuminate\Support\Js::from($distribucionClases) }};
        const datosOperarios = {{ \Illuminate\Support\Js::from($topOperarios) }};

        let claseHojaActiva = null;
        let unidadHojaClase = 'lb';
        let serieActual = 'entregas';
        let tipoGraficoProd = 'line';
        let limiteActual = 6;
        let modoDonaActual = 'balance';
        let vistaDonaActual = 'doughnut';
        let metricaOperarioActual = 'libras';

        let chartHojaClase = null;
        let chartProd = null;
        let chartDona = null;
        let chartOperarios = null;

        const tooltipEstilo = {
            backgroundColor: '#2d5743',
            titleColor: '#EEDCA6',
            bodyColor: '#F6EBCB',
            borderColor: '#C59B27',
            borderWidth: 1,
            padding: 12,
            cornerRadius: 12,
            displayColors: true
        };

        function marcarGrupoBotones(mapa, activo) {
            Object.entries(mapa).forEach(([key, id]) => {
                const btn = document.getElementById(id);
                if (!btn) return;
                if (key === String(activo)) {
                    btn.style.backgroundColor = '#2d5743';
                    btn.style.color = '#F6EBCB';
                } else {
                    btn.style.backgroundColor = 'transparent';
                    btn.style.color = '#2d5743';
                }
            });
        }

        function fmtNumeroCorto(num) {
            const n = Number(num || 0);
            return Number.isInteger(n)
                ? n.toLocaleString('en-US')
                : n.toLocaleString('en-US', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
        }

        function fmtLb(num) {
            return Number(num || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' lb';
        }

        function actualizarCentroHojaClase(idx) {
            const valEl = document.getElementById('centroHojaClaseValor');
            const lblEl = document.getElementById('centroHojaClaseLabel');
            if (!valEl || !lblEl) return;

            if (idx === null || !datosHojaPorClase[idx]) {
                if (unidadHojaClase === 'pct') {
                    valEl.textContent = totalHojaClasesNum > 0 ? '100%' : '0%';
                    lblEl.textContent = `${fmtNumeroCorto(totalHojaClasesNum)} lb totales`;
                } else {
                    valEl.textContent = fmtNumeroCorto(totalHojaClasesNum);
                    lblEl.textContent = 'lb de hoja';
                }
                return;
            }

            const item = datosHojaPorClase[idx];
            const pct = totalHojaClasesNum > 0 ? ((item.libras / totalHojaClasesNum) * 100).toFixed(1) : '0.0';

            if (unidadHojaClase === 'pct') {
                valEl.textContent = `${pct}%`;
                lblEl.textContent = `${item.clase} · ${fmtNumeroCorto(item.libras)} lb`;
            } else {
                valEl.textContent = fmtNumeroCorto(item.libras);
                lblEl.textContent = `lb · ${item.clase} (${pct}%)`;
            }
        }

        function actualizarEstilosFilasHojaClase(idxResaltado) {
            document.querySelectorAll('.fila-hoja-clase').forEach(fila => {
                const i = Number(fila.dataset.index);
                if (idxResaltado === null) {
                    fila.style.backgroundColor = '#EEDCA6';
                    fila.style.borderColor = '#D4C392';
                    fila.style.opacity = '1';
                } else if (i === idxResaltado) {
                    fila.style.backgroundColor = '#EEDCA6';
                    fila.style.borderColor = '#2d5743';
                    fila.style.opacity = '1';
                } else {
                    fila.style.backgroundColor = '#EEDCA6';
                    fila.style.borderColor = '#D4C392';
                    fila.style.opacity = '0.5';
                }
            });

            const btnReset = document.getElementById('btnResetHojaClase');
            if (btnReset) {
                btnReset.style.display = claseHojaActiva !== null ? 'inline-flex' : 'none';
            }
        }

        function renderizarChartHojaPorClase(idxFoco = null) {
            const canvas = document.getElementById('chartHojaPorClase');
            if (!canvas || typeof Chart === 'undefined') return;
            if (chartHojaClase) chartHojaClase.destroy();

            const sinDatos = totalHojaClasesNum <= 0;
            const labels = sinDatos ? ['Sin registros'] : datosHojaPorClase.map(i => i.clase);
            const valores = sinDatos ? [1] : datosHojaPorClase.map(i => i.libras);

            const colores = sinDatos
                ? ['#D4C392']
                : datosHojaPorClase.map((item, idx) => {
                    if (idxFoco === null || idxFoco === idx) return item.color;
                    return item.color + '40';
                });

            const offsets = sinDatos
                ? [0]
                : datosHojaPorClase.map((_, idx) => (idxFoco !== null && idxFoco === idx ? 10 : 0));

            chartHojaClase = new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: valores,
                        backgroundColor: colores,
                        borderColor: '#F6EBCB',
                        borderWidth: 3,
                        offset: offsets,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    animation: { duration: 450 },
                    onClick: (_, elements) => {
                        if (sinDatos) return;
                        if (elements.length > 0) {
                            seleccionarHojaClase(elements[0].index);
                        } else {
                            seleccionarHojaClase(null);
                        }
                    },
                    onHover: (event, elements) => {
                        event.native.target.style.cursor = !sinDatos && elements.length > 0 ? 'pointer' : 'default';
                        if (sinDatos) return;
                        if (elements.length > 0) {
                            const i = elements[0].index;
                            actualizarCentroHojaClase(i);
                            actualizarEstilosFilasHojaClase(i);
                        } else {
                            actualizarCentroHojaClase(claseHojaActiva);
                            actualizarEstilosFilasHojaClase(claseHojaActiva);
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...tooltipEstilo,
                            enabled: !sinDatos,
                            callbacks: {
                                label: ctx => {
                                    const val = Number(ctx.parsed || 0);
                                    const pct = totalHojaClasesNum > 0 ? ((val / totalHojaClasesNum) * 100).toFixed(1) : '0.0';
                                    return ` ${ctx.label}: ${fmtNumeroCorto(val)} lb (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });

            actualizarCentroHojaClase(idxFoco);
            actualizarEstilosFilasHojaClase(idxFoco);
        }

        function previsualizarHojaClase(idx) {
            if (totalHojaClasesNum <= 0) return;
            renderizarChartHojaPorClase(idx);
        }

        function restaurarHojaClase() {
            if (totalHojaClasesNum <= 0) return;
            renderizarChartHojaPorClase(claseHojaActiva);
        }

        function seleccionarHojaClase(idx) {
            if (idx === null || claseHojaActiva === idx) {
                claseHojaActiva = null;
            } else {
                claseHojaActiva = idx;
            }
            renderizarChartHojaPorClase(claseHojaActiva);
        }

        function cambiarUnidadHojaClase(unidad) {
            unidadHojaClase = unidad;
            marcarGrupoBotones({ lb: 'btnUnidadLb', pct: 'btnUnidadPct' }, unidad);
            document.querySelectorAll('.valor-hoja-clase').forEach(el => {
                el.textContent = unidad === 'pct' ? el.dataset.pct : el.dataset.lb;
            });
            actualizarCentroHojaClase(claseHojaActiva);
        }

        function renderizarChartProduccion() {
            const canvas = document.getElementById('chartProduccionDespalillo');
            if (!canvas || typeof Chart === 'undefined') return;
            if (chartProd) chartProd.destroy();

            const cfg = etiquetasSerie[serieActual];
            document.getElementById('subtituloProduccion').textContent = `Flujo reciente de libras · ${cfg.titulo} (últimos ${limiteActual})`;

            let labels = [];
            let datasets = [];
            let valoresStats = [];
            let textoDetalle = 'Sin registros recientes en esta categoría.';

            if (serieActual === 'comparativa') {
                const ent = (seriesDespalillo.entregas || []).slice(0, limiteActual).reverse();
                const det = (seriesDespalillo.detallado || []).slice(0, limiteActual).reverse();
                const ven = (seriesDespalillo.venas || []).slice(0, limiteActual).reverse();

                const maxLen = Math.max(ent.length, det.length, ven.length);
                const refBase = ent.length === maxLen ? ent : (det.length === maxLen ? det : ven);
                labels = refBase.map((item, idx) => item?.fecha || `#${idx + 1}`);

                const mapVal = (arr) => Array.from({ length: maxLen }, (_, i) => arr[i]?.valor ?? 0);
                const dEnt = mapVal(ent);
                const dDet = mapVal(det);
                const dVen = mapVal(ven);

                valoresStats = [...dEnt, ...dDet, ...dVen].filter(v => v > 0);
                textoDetalle = `Comparando ${ent.length} entregas, ${det.length} registros detallados y ${ven.length} registros de vena.`;

                datasets = [
                    {
                        label: 'Entregas (lb)',
                        data: dEnt,
                        borderColor: '#2d5743',
                        backgroundColor: tipoGraficoProd === 'bar' ? 'rgba(45, 87, 67, 0.85)' : 'rgba(45, 87, 67, 0.16)',
                        pointBackgroundColor: '#2d5743',
                        pointRadius: 4,
                        borderWidth: 2.5,
                        borderRadius: 6,
                        fill: tipoGraficoProd === 'line',
                        tension: 0.3
                    },
                    {
                        label: 'Detallado (lb)',
                        data: dDet,
                        borderColor: '#C59B27',
                        backgroundColor: tipoGraficoProd === 'bar' ? 'rgba(197, 155, 39, 0.85)' : 'rgba(197, 155, 39, 0.18)',
                        pointBackgroundColor: '#C59B27',
                        pointRadius: 4,
                        borderWidth: 2.5,
                        borderRadius: 6,
                        fill: tipoGraficoProd === 'line',
                        tension: 0.3
                    },
                    {
                        label: 'Venas (lb)',
                        data: dVen,
                        borderColor: '#8A5A10',
                        backgroundColor: tipoGraficoProd === 'bar' ? 'rgba(138, 90, 16, 0.8)' : 'rgba(138, 90, 16, 0.14)',
                        pointBackgroundColor: '#8A5A10',
                        pointRadius: 4,
                        borderWidth: 2.5,
                        borderRadius: 6,
                        fill: tipoGraficoProd === 'line',
                        tension: 0.3
                    }
                ];
            } else {
                const lista = (seriesDespalillo[serieActual] || []).slice(0, limiteActual).reverse();
                labels = lista.map(i => i.fecha);
                valoresStats = lista.map(i => Number(i.valor || 0));
                const ultimo = lista.length > 0 ? lista[lista.length - 1] : null;
                textoDetalle = ultimo ? ultimo.detalle : `Sin registros de ${cfg.titulo.toLowerCase()} todavía.`;

                datasets = [{
                    label: `${cfg.titulo} (lb)`,
                    data: valoresStats,
                    borderColor: cfg.color,
                    backgroundColor: tipoGraficoProd === 'bar' ? 'rgba(45, 87, 67, 0.82)' : cfg.fondo,
                    hoverBackgroundColor: '#C59B27',
                    pointBackgroundColor: '#C59B27',
                    pointBorderColor: '#2d5743',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    borderWidth: 2.8,
                    borderRadius: 8,
                    fill: tipoGraficoProd === 'line',
                    tension: 0.3
                }];
            }

            const total = valoresStats.reduce((a, b) => a + b, 0);
            const prom = valoresStats.length > 0 ? total / valoresStats.length : 0;
            const maxVal = valoresStats.length > 0 ? Math.max(...valoresStats) : 0;
            const ultimoVal = valoresStats.length > 0 ? valoresStats[valoresStats.length - 1] : 0;

            document.getElementById('statUltimoProd').textContent = fmtLb(ultimoVal);
            document.getElementById('statTotalProd').textContent = fmtLb(total);
            document.getElementById('statPromedioProd').textContent = fmtLb(prom);
            document.getElementById('statMaxProd').textContent = fmtLb(maxVal);
            document.getElementById('detalleUltimaProd').textContent = textoDetalle;

            chartProd = new Chart(canvas, {
                type: tipoGraficoProd,
                data: { labels, datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    animation: { duration: 600 },
                    plugins: {
                        legend: {
                            display: serieActual === 'comparativa',
                            position: 'top',
                            labels: { color: '#2d5743', font: { size: 12, weight: '600' }, usePointStyle: true, padding: 16 }
                        },
                        tooltip: {
                            ...tooltipEstilo,
                            callbacks: {
                                label: ctx => ` ${ctx.dataset.label}: ${Number(ctx.parsed.y || 0).toFixed(2)} lb`
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#3A5A40', font: { size: 12 } } },
                        y: { beginAtZero: true, grid: { color: '#D4C392' }, ticks: { color: '#3A5A40', font: { size: 12 }, callback: v => v + ' lb' } }
                    }
                }
            });
        }

        function cambiarSerieProd(nuevaSerie) {
            serieActual = nuevaSerie;
            marcarGrupoBotones({
                entregas: 'btnSerieEntregas',
                detallado: 'btnSerieDetallado',
                venas: 'btnSerieVenas',
                comparativa: 'btnSerieComparativa'
            }, nuevaSerie);
            renderizarChartProduccion();
        }

        function cambiarTipoGraficoProd(tipo) {
            tipoGraficoProd = tipo;
            marcarGrupoBotones({ line: 'btnTipoLine', bar: 'btnTipoBar' }, tipo);
            renderizarChartProduccion();
        }

        function cambiarLimiteProd(lim) {
            limiteActual = lim;
            marcarGrupoBotones({ '6': 'btnLim6', '12': 'btnLim12', '20': 'btnLim20' }, lim);
            renderizarChartProduccion();
        }

        function renderizarChartDona() {
            const canvas = document.getElementById('chartDistribucionDespalillo');
            if (!canvas || typeof Chart === 'undefined') return;
            if (chartDona) chartDona.destroy();

            const paleta = ['#2d5743', '#C59B27', '#4F775C', '#8A5A10', '#6B8E78', '#B69546'];
            const leyendaEl = document.getElementById('leyendaDona');
            const centroEl = document.getElementById('centroDona');

            let labels = [];
            let valores = [];
            let colores = [];
            let sinDatos = false;

            if (modoDonaActual === 'balance') {
                document.getElementById('subtituloDona').textContent = 'Proporción de rendimiento en planta';
                const total = datosBalance.hoja + datosBalance.vena;
                sinDatos = total === 0;
                labels = ['Hoja detallada', 'Vena extraída'];
                valores = sinDatos ? [1] : [datosBalance.hoja, datosBalance.vena];
                colores = sinDatos ? ['#D4C392'] : ['#2d5743', '#C59B27'];

                document.getElementById('porcentajeCentroDona').textContent = `${datosBalance.rendimiento}%`;
                document.getElementById('textoCentroDona').textContent = 'Rendimiento';

                leyendaEl.innerHTML = `
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl" style="background-color:#EEDCA6;">
                        <span class="inline-flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full" style="background-color:#2d5743;"></span><span>Hoja detallada</span></span>
                        <span class="font-bold">${datosBalance.hoja.toFixed(2)} lb</span>
                    </div>
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl" style="background-color:#EEDCA6;">
                        <span class="inline-flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full" style="background-color:#C59B27;"></span><span>Vena extraída</span></span>
                        <span class="font-bold">${datosBalance.vena.toFixed(2)} lb</span>
                    </div>
                `;
            } else {
                document.getElementById('subtituloDona').textContent = 'Volumen por clase de tabaco';
                sinDatos = datosClases.length === 0;
                labels = sinDatos ? ['Sin datos'] : datosClases.map(c => c.clase);
                valores = sinDatos ? [1] : datosClases.map(c => c.total);
                colores = sinDatos ? ['#D4C392'] : datosClases.map((_, i) => paleta[i % paleta.length]);

                document.getElementById('porcentajeCentroDona').textContent = datosClases.length;
                document.getElementById('textoCentroDona').textContent = datosClases.length === 1 ? 'Clase activa' : 'Clases activas';

                leyendaEl.innerHTML = !sinDatos
                    ? datosClases.slice(0, 4).map((c, i) => `
                        <div class="flex items-center justify-between px-3 py-2 rounded-xl" style="background-color:#EEDCA6;">
                            <span class="inline-flex items-center gap-2 truncate pr-2">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color:${paleta[i % paleta.length]};"></span>
                                <span class="truncate">${c.clase}</span>
                            </span>
                            <span class="font-bold shrink-0">${Number(c.total).toFixed(1)} lb</span>
                        </div>
                    `).join('')
                    : `<p class="col-span-2 text-center text-xs py-2" style="color:#8A7430;">Sin volúmenes clasificados aún.</p>`;
            }

            centroEl.style.display = vistaDonaActual === 'doughnut' ? 'flex' : 'none';

            const opcionesBase = {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 600 },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        ...tooltipEstilo,
                        enabled: !sinDatos,
                        callbacks: {
                            label: ctx => {
                                const val = vistaDonaActual === 'bar' ? ctx.parsed.y : ctx.parsed;
                                return ` ${ctx.label}: ${Number(val || 0).toFixed(2)} lb`;
                            }
                        }
                    }
                }
            };

            if (vistaDonaActual === 'doughnut') {
                opcionesBase.cutout = '65%';
            } else {
                opcionesBase.scales = {
                    x: { grid: { display: false }, ticks: { color: '#3A5A40', font: { size: 12 } } },
                    y: { beginAtZero: true, grid: { color: '#D4C392' }, ticks: { color: '#3A5A40', font: { size: 12 }, callback: v => v + ' lb' } }
                };
            }

            chartDona = new Chart(canvas, {
                type: vistaDonaActual,
                data: {
                    labels,
                    datasets: [{
                        label: 'Libras',
                        data: valores,
                        backgroundColor: colores,
                        borderColor: vistaDonaActual === 'doughnut' ? '#F6EBCB' : colores,
                        borderWidth: vistaDonaActual === 'doughnut' ? 4 : 1,
                        borderRadius: vistaDonaActual === 'bar' ? 10 : 0,
                        hoverOffset: vistaDonaActual === 'doughnut' ? 8 : 0
                    }]
                },
                options: opcionesBase
            });
        }

        function cambiarModoDona(modo) {
            modoDonaActual = modo;
            marcarGrupoBotones({ balance: 'btnModoBalance', clases: 'btnModoClases' }, modo);
            renderizarChartDona();
        }

        function cambiarVistaDona(vista) {
            vistaDonaActual = vista;
            marcarGrupoBotones({ doughnut: 'btnVistaDona', bar: 'btnVistaBarraDona' }, vista);
            renderizarChartDona();
        }

        function renderizarChartOperarios() {
            const canvas = document.getElementById('chartOperariosDespalillo');
            if (!canvas || typeof Chart === 'undefined') return;
            if (chartOperarios) chartOperarios.destroy();

            const hayDatos = datosOperarios.length > 0;
            const esLibras = metricaOperarioActual === 'libras';

            document.getElementById('subtituloOperarios').textContent = esLibras
                ? 'Top 6 por volumen entregado reciente (lb)'
                : 'Top 6 por cantidad de entregas registradas';

            const labels = hayDatos ? datosOperarios.map(o => o.nombre) : ['Sin entregas aún'];
            const valores = hayDatos ? datosOperarios.map(o => esLibras ? o.libras : o.entregas) : [0];

            chartOperarios = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: esLibras ? 'Libras entregadas' : 'Entregas',
                        data: valores,
                        backgroundColor: hayDatos ? ['#2d5743', '#3A5A40', '#4F775C', '#C59B27', '#A58122', '#8A5A10'] : ['#D4C392'],
                        hoverBackgroundColor: '#C59B27',
                        borderRadius: 10,
                        barThickness: 26
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 600 },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...tooltipEstilo,
                            enabled: hayDatos,
                            callbacks: {
                                label: ctx => esLibras
                                    ? ` ${Number(ctx.parsed.x || 0).toFixed(2)} lb entregadas`
                                    : ` ${ctx.parsed.x} entrega(s)`
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: '#D4C392' },
                            ticks: {
                                color: '#3A5A40',
                                font: { size: 12 },
                                callback: v => esLibras ? v + ' lb' : v
                            }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { color: '#2d5743', font: { size: 12, weight: '600' } }
                        }
                    }
                }
            });
        }

        function cambiarMetricaOperario(metrica) {
            metricaOperarioActual = metrica;
            marcarGrupoBotones({ libras: 'btnOpLibras', entregas: 'btnOpEntregas' }, metrica);
            renderizarChartOperarios();
        }

        function cambiarTabBitacora(tab) {
            const pEnt = document.getElementById('panelTabEntregas');
            const pCie = document.getElementById('panelTabCierres');
            marcarGrupoBotones({ entregas: 'tabBtnEntregas', cierres: 'tabBtnCierres' }, tab);

            if (tab === 'entregas') {
                pEnt.style.display = 'block';
                pCie.style.display = 'none';
            } else {
                pEnt.style.display = 'none';
                pCie.style.display = 'block';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderizarChartHojaPorClase();
            renderizarChartProduccion();
            renderizarChartDona();
            renderizarChartOperarios();
        });
    </script>
</x-app-layout>
