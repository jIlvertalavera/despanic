<x-app-layout>
    @php
        $listaSalidas   = $exit_dryings ?? $exitDryings ?? $exits ?? $records ?? collect();
        $coleccion      = method_exists($listaSalidas, 'getCollection') ? $listaSalidas->getCollection() : $listaSalidas;
        $totalRegistros = method_exists($listaSalidas, 'total') ? $listaSalidas->total() : $coleccion->count();

        $pesoSecoTotal     = (float) $coleccion->sum('weight_dry_exit');
        $pacasTotales      = (int) $coleccion->sum('quantity_bale');
        $remanenteTotal    = (float) $coleccion->sum('remnat_weight');

        $routePrefix = Route::has('exit_dryings.create') ? 'exit_dryings' : 'exit_drying';

        $pdfRoute = collect(['reports.exit_dryings.pdf', 'exit_dryings.pdf', 'reports.dryings.pdf'])
            ->first(fn ($r) => Route::has($r));
        $excelRoute = collect(['reports.exit_dryings.excel', 'exit_dryings.excel', 'reports.dryings.excel'])
            ->first(fn ($r) => Route::has($r));
    @endphp

    <div class="py-7 px-4 sm:px-8 max-w-[1440px] mx-auto space-y-6">

        {{-- Encabezado --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600">
                    <span>Área 04</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-slate-500">Proceso de Secadero</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mt-1">
                    Salida de Secadero
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Control de peso seco obtenido, pacas empacadas, remanente y fecha de recolección.
                </p>
            </div>

            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0">
                @if (Route::has('drying.menu'))
                    <a href="{{ route('drying.menu') }}" class="dp-btn dp-btn-secondary whitespace-nowrap">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @elseif (Route::has('dryings.menu'))
                    <a href="{{ route('dryings.menu') }}" class="dp-btn dp-btn-secondary whitespace-nowrap">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @endif

                <a href="{{ $pdfRoute ? route($pdfRoute) : '#' }}" class="dp-btn dp-btn-secondary whitespace-nowrap">
                    <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>PDF</span>
                </a>

                <a href="{{ $excelRoute ? route($excelRoute) : '#' }}" class="dp-btn dp-btn-secondary whitespace-nowrap">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Excel</span>
                </a>

                <a href="{{ route($routePrefix . '.create') }}" class="dp-btn dp-btn-primary whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nueva Salida</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Salidas Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Registradas en secadero</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso Seco Salida</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($pesoSecoTotal, 2) }} <span class="text-sm font-semibold text-slate-400">lbs</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Acumulado en vista</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pacas Obtenidas</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ number_format($pacasTotales) }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Total en vista</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso Remanente</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($remanenteTotal, 2) }} <span class="text-sm font-semibold text-slate-400">lbs</span>
                        </p>
                        <p class="text-xs text-amber-600 font-semibold mt-1">Saldo en vista</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla principal --}}
        <div class="dp-card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200/80 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="relative flex-1 max-w-sm">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           id="dp-search-exit-dryings"
                           placeholder="Buscar por salida, recepción, clase, pacas o fecha..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <span class="text-xs font-medium text-slate-500">
                    {{ $coleccion->count() }} {{ $coleccion->count() === 1 ? 'registro en vista' : 'registros en vista' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-exit-dryings-table">
                    <thead>
                        <tr>
                            <th class="text-left">Salida / Recepción</th>
                            <th class="text-left">Clase de Tabaco</th>
                            <th class="text-left">Fecha Recolección</th>
                            <th class="text-right">Peso Húmedo / Seco</th>
                            <th class="text-center">Pacas / Remanente</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaSalidas as $salida)
                            @php
                                $claseRel   = $salida->tobaccoClass ?? $salida->tobacco_class ?? null;
                                $claseTxt   = $claseRel?->name ?? $claseRel?->nombre ?? ($salida->tobacco_classes_id ? 'Clase #' . $salida->tobacco_classes_id : '—');
                                $pesoHum    = (float) ($salida->humedity_weight_entry ?? 0);
                                $pesoSeco   = (float) ($salida->weight_dry_exit ?? 0);
                                $pacas      = (int) ($salida->quantity_bale ?? 0);
                                $remanente  = (float) ($salida->remnat_weight ?? 0);

                                $fechaFmt = '—';
                                if (!empty($salida->pickup_date)) {
                                    try {
                                        $fechaFmt = \Carbon\Carbon::parse($salida->pickup_date)->format('d/m/Y');
                                    } catch (\Throwable $e) {
                                        $fechaFmt = $salida->pickup_date;
                                    }
                                }
                            @endphp
                            <tr data-search="{{ strtolower('salida #' . $salida->id . ' rec #' . $salida->drying_reception_id . ' ' . $claseTxt . ' ' . $fechaFmt . ' ' . $pesoSeco . ' ' . $pacas . ' ' . $remanente) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $salida->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route($routePrefix . '.show', $salida->id) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                SALIDA #{{ str_pad((string) $salida->id, 3, '0', STR_PAD_LEFT) }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">
                                                REC #{{ str_pad((string) ($salida->drying_reception_id ?? 0), 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap">
                                    <span class="dp-badge dp-badge-info">
                                        <span class="dp-badge-dot"></span>
                                        {{ $claseTxt }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-600 font-medium">
                                    {{ $fechaFmt }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <p class="dp-mono font-bold text-slate-900">
                                        {{ number_format($pesoSeco, 2) }} <span class="text-xs text-slate-400 font-medium">lbs seco</span>
                                    </p>
                                    <p class="dp-mono text-[11px] text-slate-400">
                                        Ingreso: {{ number_format($pesoHum, 2) }} lbs
                                    </p>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold dp-mono">
                                        {{ $pacas }} {{ $pacas === 1 ? 'paca' : 'pacas' }}
                                    </span>
                                    <p class="dp-mono text-[11px] text-amber-700 mt-1">
                                        Rem: {{ number_format($remanente, 2) }} lbs
                                    </p>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route($routePrefix . '.show', $salida->id) }}"
                                           title="Ver salida"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route($routePrefix . '.edit', $salida->id) }}"
                                           title="Editar salida"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route($routePrefix . '.destroy', $salida->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="la salida de secadero #{{ $salida->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar salida"
                                                    class="dp-btn-icon text-slate-600 hover:text-red-600 hover:bg-red-50 hover:border-red-200">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">No hay salidas de secadero registradas todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando la primera salida de tabaco seco y pacas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaSalidas, 'links') && $listaSalidas->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaSalidas->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-exit-dryings');
            const rows = document.querySelectorAll('#dp-exit-dryings-table tbody tr[data-search]');

            searchInput?.addEventListener('input', () => {
                const term = searchInput.value.trim().toLowerCase();
                rows.forEach((row) => {
                    row.style.display = (term === '' || (row.dataset.search || '').includes(term)) ? '' : 'none';
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
