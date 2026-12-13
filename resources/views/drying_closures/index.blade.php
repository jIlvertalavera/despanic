<x-app-layout>
    @php
        $listaCierres   = $drying_closures ?? $drying_clousures ?? $dryingClosures ?? $closures ?? $records ?? collect();
        $coleccion      = method_exists($listaCierres, 'getCollection') ? $listaCierres->getCollection() : $listaCierres;
        $totalRegistros = method_exists($listaCierres, 'total') ? $listaCierres->total() : $coleccion->count();

        $pesoSecoTotal = (float) $coleccion->sum('weight_dry');
        $pacasTotales  = (int) $coleccion->sum('bales_total');
        $mermaPromedio = $coleccion->count() > 0 ? (float) $coleccion->avg('percentage_loss') : 0.0;

        $routePrefix = Route::has('drying_closures.create') ? 'drying_closures' : 'drying_clousures';

        $pdfRoute = collect(['reports.drying_closures.pdf', 'reports.drying_clousures.pdf', 'drying_closures.pdf', 'reports.dryings.pdf'])
            ->first(fn ($r) => Route::has($r));
        $excelRoute = collect(['reports.drying_closures.excel', 'reports.drying_clousures.excel', 'drying_closures.excel', 'reports.dryings.excel'])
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
                    Cierre de Secadero
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Consolidado final de secado: peso seco, pérdida de humedad, pacas totales y estado de cierre.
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
                    <span>Nuevo Cierre</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Cierres Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Lotes cerrados en secadero</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso Seco Total</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pacas Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ number_format($pacasTotales) }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Empacadas en vista</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Merma Promedio</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($mermaPromedio, 2) }}<span class="text-sm font-semibold text-slate-400">%</span>
                        </p>
                        <p class="text-xs text-amber-600 font-semibold mt-1">Pérdida de humedad</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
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
                           id="dp-search-drying-closures"
                           placeholder="Buscar por cierre, recepción, fecha, estado o pacas..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <span class="text-xs font-medium text-slate-500">
                    {{ $coleccion->count() }} {{ $coleccion->count() === 1 ? 'registro en vista' : 'registros en vista' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-drying-closures-table">
                    <thead>
                        <tr>
                            <th class="text-left">Cierre / Recepción</th>
                            <th class="text-left">Fecha Cierre</th>
                            <th class="text-right">Húmedo / Seco</th>
                            <th class="text-center">Merma (%)</th>
                            <th class="text-center">Pacas / Horas</th>
                            <th class="text-center">Estado Final</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaCierres as $cierre)
                            @php
                                $pesoDamp   = (float) ($cierre->weight_damp ?? 0);
                                $pesoDry    = (float) ($cierre->weight_dry ?? 0);
                                $mermaLbs   = (float) ($cierre->loss_humedity ?? 0);
                                $mermaPct   = (float) ($cierre->percentage_loss ?? 0);
                                $pacas      = (int) ($cierre->bales_total ?? 0);
                                $horas      = (float) ($cierre->hours_total ?? 0);
                                $estadoTxt  = $cierre->final_status ?? 'Cerrado';
                                $esCerrado  = in_array(mb_strtolower(trim((string) $estadoTxt)), ['cerrado', 'finalizado', 'completado'], true);

                                $fechaCierre = '—';
                                if (!empty($cierre->date_cloused)) {
                                    try {
                                        $fechaCierre = \Carbon\Carbon::parse($cierre->date_cloused)->format('d/m/Y');
                                    } catch (\Throwable $e) {
                                        $fechaCierre = $cierre->date_cloused;
                                    }
                                }
                            @endphp
                            <tr data-search="{{ strtolower('cierre #' . $cierre->id . ' rec #' . $cierre->drying_reception_id . ' ' . $fechaCierre . ' ' . $pesoDry . ' ' . $pacas . ' ' . $estadoTxt) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $cierre->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route($routePrefix . '.show', $cierre->id) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                CIERRE #{{ str_pad((string) $cierre->id, 3, '0', STR_PAD_LEFT) }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">
                                                REC #{{ str_pad((string) ($cierre->drying_reception_id ?? 0), 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-600 font-medium">
                                    {{ $fechaCierre }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <p class="dp-mono font-bold text-slate-900">
                                        {{ number_format($pesoDry, 2) }} <span class="text-xs text-slate-400 font-medium">lbs seco</span>
                                    </p>
                                    <p class="dp-mono text-[11px] text-slate-400">
                                        Húm: {{ number_format($pesoDamp, 2) }} lbs
                                    </p>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-bold dp-mono">
                                        {{ number_format($mermaPct, 2) }}%
                                    </span>
                                    <p class="dp-mono text-[11px] text-slate-400 mt-0.5">
                                        -{{ number_format($mermaLbs, 2) }} lbs
                                    </p>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold dp-mono">
                                        {{ $pacas }} {{ $pacas === 1 ? 'paca' : 'pacas' }}
                                    </span>
                                    <p class="dp-mono text-[11px] text-slate-400 mt-0.5">
                                        {{ number_format($horas, 1) }} hrs
                                    </p>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="dp-badge {{ $esCerrado ? 'dp-badge-success' : 'dp-badge-neutral' }}">
                                        <span class="dp-badge-dot"></span>
                                        {{ $estadoTxt }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route($routePrefix . '.show', $cierre->id) }}"
                                           title="Ver cierre"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route($routePrefix . '.edit', $cierre->id) }}"
                                           title="Editar cierre"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route($routePrefix . '.destroy', $cierre->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="el cierre de secadero #{{ $cierre->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar cierre"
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
                                <td colspan="7" class="py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">No hay cierres de secadero registrados todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el primer cierre consolidado de secadero.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaCierres, 'links') && $listaCierres->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaCierres->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-drying-closures');
            const rows = document.querySelectorAll('#dp-drying-closures-table tbody tr[data-search]');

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
