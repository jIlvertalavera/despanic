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

        $classesMap = $hasClasses
            ? \Illuminate\Support\Facades\DB::table('tobacco_classes')->get()->keyBy('id')
            : collect();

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

        $delivRows   = $hasDeliv    ? \Illuminate\Support\Facades\DB::table('destemming_deliveries')->orderByDesc('id')->limit(100)->get() : collect();
        $detailRows  = $hasDetailed ? \Illuminate\Support\Facades\DB::table('detailed_destemmings')->orderByDesc('id')->limit(100)->get() : collect();
        $veinRows    = $hasVeins    ? \Illuminate\Support\Facades\DB::table('vein_destemmings')->orderByDesc('id')->limit(100)->get() : collect();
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
                            <h3 class="text-xl font-bold tracking-tight" style="color: #2d5743;">Cajones</h3>
                            <p class="text-sm mt-2 leading-relaxed" style="color: #3A5A40;">
                                Ubica la hoja despalillada y controla su asignación.
                            </p>
                        </div>

                        <div class="pt-4 mt-6 border-t flex items-center justify-between text-xs sm:text-sm font-semibold"
                             style="border-color: #D4C392; color: #2d5743;">
                            <span>{{ $drawerCount }} {{ $drawerCount === 1 ? 'cajón con hoja' : 'cajones con hoja' }}</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: #C59B27;">→</span>
                        </div>
                    </a>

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

            <div class="rounded-3xl p-6 sm:p-7 border shadow-sm space-y-5" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold flex items-center gap-2" style="color: #2d5743;">
                            <svg class="w-5 h-5" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            <span>Evolución de producción en despalillo</span>
                        </h3>
                        <p id="subtituloProduccion" class="text-xs mt-0.5" style="color: #3A5A40;">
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
                        </div>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btnTipoBar" onclick="cambiarTipoGraficoProd('bar')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Barras
                            </button>
                            <button type="button" id="btnTipoLine" onclick="cambiarTipoGraficoProd('line')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                Línea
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
                        </div>
                    </div>
                </div>

                <div class="flex items-baseline gap-2">
                    <span id="statUltimoProd" class="text-4xl font-bold" style="color: #2d5743;">0</span>
                    <span class="text-xs" style="color: #3A5A40;">lb · Último registro</span>
                </div>

                <div style="position: relative; width: 100%; height: 280px;">
                    <canvas id="chartProduccionDespalillo"></canvas>
                </div>

                <p id="detalleUltimaProd" class="pt-3 border-t text-xs" style="border-color: #D4C392; color: #3A5A40;">
                    Sin registros recientes en esta categoría.
                </p>
            </div>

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

            <div class="pt-2 border-t flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs" style="border-color: #C59B27; color: #3A5A40;">
                <span>© {{ date('Y') }} DESPANIC S.A. · Trazabilidad Tabacalera</span>
                <span>Área 03 · Despalillo</span>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const seriesDespalillo = {
            entregas:  {{ \Illuminate\Support\Js::from($serieEntregas) }},
            detallado: {{ \Illuminate\Support\Js::from($serieDetallado) }},
            venas:     {{ \Illuminate\Support\Js::from($serieVenas) }}
        };

        const etiquetasSerie = {
            entregas:  { titulo: 'Entregas',  color: '#2d5743', fondo: 'rgba(45, 87, 67, 0.22)' },
            detallado: { titulo: 'Detallado', color: '#3A5A40', fondo: 'rgba(197, 155, 39, 0.28)' },
            venas:     { titulo: 'Venas',     color: '#8A5A10', fondo: 'rgba(138, 90, 16, 0.24)' }
        };

        let serieActual = seriesDespalillo.entregas.length > 0
            ? 'entregas'
            : (seriesDespalillo.detallado.length > 0 ? 'detallado' : (seriesDespalillo.venas.length > 0 ? 'venas' : 'entregas'));
        let tipoGraficoProd = 'bar';
        let limiteActual = 6;
        let chartProd = null;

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

        function renderizarChartProduccion() {
            const canvas = document.getElementById('chartProduccionDespalillo');
            if (!canvas || typeof Chart === 'undefined') return;
            if (chartProd) chartProd.destroy();

            const cfg = etiquetasSerie[serieActual] || etiquetasSerie.entregas;
            const lista = (seriesDespalillo[serieActual] || []).slice(0, limiteActual).reverse();
            const labels = lista.length > 0 ? lista.map(i => i.fecha) : ['Sin datos'];
            const valores = lista.length > 0 ? lista.map(i => Number(i.valor || 0)) : [0];
            const ultimo = lista.length > 0 ? lista[lista.length - 1] : null;

            document.getElementById('subtituloProduccion').textContent = `Flujo reciente de libras · ${cfg.titulo}`;
            document.getElementById('statUltimoProd').textContent = ultimo
                ? Number(ultimo.valor).toLocaleString('en-US', { maximumFractionDigits: 2 })
                : '0';
            document.getElementById('detalleUltimaProd').textContent = ultimo
                ? ultimo.detalle
                : `Sin registros de ${cfg.titulo.toLowerCase()} todavía.`;

            chartProd = new Chart(canvas, {
                type: tipoGraficoProd,
                data: {
                    labels,
                    datasets: [{
                        label: `${cfg.titulo} (lb)`,
                        data: valores,
                        borderColor: cfg.color,
                        backgroundColor: tipoGraficoProd === 'bar' ? 'rgba(45, 87, 67, 0.85)' : cfg.fondo,
                        hoverBackgroundColor: '#C59B27',
                        pointBackgroundColor: '#C59B27',
                        pointBorderColor: '#2d5743',
                        pointRadius: 5,
                        borderWidth: 2,
                        borderRadius: 8,
                        fill: tipoGraficoProd === 'line',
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
                                label: ctx => ` ${Number(ctx.parsed.y || 0).toFixed(2)} lb`
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#3A5A40', font: { size: 11 } } },
                        y: { beginAtZero: true, grid: { color: '#D4C392' }, ticks: { color: '#3A5A40', font: { size: 11 }, callback: v => v + ' lb' } }
                    }
                }
            });
        }

        function cambiarSerieProd(nuevaSerie) {
            serieActual = nuevaSerie;
            marcarGrupoBotones({ entregas: 'btnSerieEntregas', detallado: 'btnSerieDetallado', venas: 'btnSerieVenas' }, nuevaSerie);
            renderizarChartProduccion();
        }

        function cambiarTipoGraficoProd(tipo) {
            tipoGraficoProd = tipo;
            marcarGrupoBotones({ bar: 'btnTipoBar', line: 'btnTipoLine' }, tipo);
            renderizarChartProduccion();
        }

        function cambiarLimiteProd(lim) {
            limiteActual = lim;
            marcarGrupoBotones({ '6': 'btnLim6', '12': 'btnLim12' }, lim);
            renderizarChartProduccion();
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

        function iniciarDespalilloChart() {
            marcarGrupoBotones({ entregas: 'btnSerieEntregas', detallado: 'btnSerieDetallado', venas: 'btnSerieVenas' }, serieActual);
            marcarGrupoBotones({ bar: 'btnTipoBar', line: 'btnTipoLine' }, tipoGraficoProd);
            marcarGrupoBotones({ '6': 'btnLim6', '12': 'btnLim12' }, limiteActual);
            renderizarChartProduccion();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', iniciarDespalilloChart);
        } else {
            iniciarDespalilloChart();
        }
    </script>
</x-app-layout>
