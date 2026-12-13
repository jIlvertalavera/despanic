<x-app-layout>
    @php
        $listaRecepciones = $drying_receptions ?? $dryingReceptions ?? $receptions ?? $records ?? collect();
        $coleccion        = method_exists($listaRecepciones, 'getCollection') ? $listaRecepciones->getCollection() : $listaRecepciones;
        $totalRegistros   = method_exists($listaRecepciones, 'total') ? $listaRecepciones->total() : $coleccion->count();

        $totalGold = (float) $coleccion->sum('weigth_gold');
        $totalDamp = (float) $coleccion->sum('weight_damp');

        $esFinalizado = fn ($r) => in_array(
            mb_strtolower(trim((string) ($r->status ?? ''))),
            ['finalizado', 'completado', 'cerrado', 'secado'],
            true
        );

        $enProceso   = $coleccion->reject($esFinalizado)->count();
        $finalizados = $coleccion->filter($esFinalizado)->count();

        $pdfRoute = collect(['reports.drying_receptions.pdf', 'drying_receptions.pdf', 'reports.dryings.pdf'])
            ->first(fn ($r) => Route::has($r));
        $excelRoute = collect(['reports.drying_receptions.excel', 'drying_receptions.excel', 'reports.dryings.excel'])
            ->first(fn ($r) => Route::has($r));
    @endphp

    <div class="py-7 px-4 sm:px-8 max-w-[1440px] mx-auto space-y-6">

        {{-- Encabezado --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600">
                    <span>Área 04</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-slate-500">Proceso de Secadero</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mt-1">
                    Recepción de Secadero
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Control de ingreso de tabaco desde cierres de despalillo: peso gold, peso húmedo y estado en secadero.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Route::has('drying.menu'))
                    <a href="{{ route('drying.menu') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @elseif (Route::has('dryings.menu'))
                    <a href="{{ route('dryings.menu') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @endif

                <a href="{{ $pdfRoute ? route($pdfRoute) : '#' }}" class="dp-btn dp-btn-secondary">
                    <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>PDF</span>
                </a>

                <a href="{{ $excelRoute ? route($excelRoute) : '#' }}" class="dp-btn dp-btn-secondary">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Excel</span>
                </a>

                <a href="{{ route('drying_receptions.create') }}" class="dp-btn dp-btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nueva Recepción</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Recepciones</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Ingresos a secadero</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso Gold</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($totalGold, 2) }} <span class="text-sm font-semibold text-slate-400">lbs</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Acumulado en vista</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso Húmedo</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($totalDamp, 2) }} <span class="text-sm font-semibold text-slate-400">lbs</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Acumulado en vista</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">En Proceso</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $enProceso }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Finalizados: {{ $finalizados }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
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
                           id="dp-search-drying-receptions"
                           placeholder="Buscar por recepción, cierre, pilón, fecha o estado..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <div class="flex items-center gap-1.5 bg-slate-200/70 p-1 rounded-xl self-start sm:self-auto">
                    <button type="button" data-filter-status="all"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-xs transition">
                        Todos
                    </button>
                    <button type="button" data-filter-status="activo"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        En Proceso
                    </button>
                    <button type="button" data-filter-status="finalizado"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        Finalizados
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-drying-receptions-table">
                    <thead>
                        <tr>
                            <th class="text-left">Recepción / Cierre Base</th>
                            <th class="text-left">Fecha Ingreso</th>
                            <th class="text-right">Peso Gold</th>
                            <th class="text-right">Peso Húmedo</th>
                            <th class="text-center">Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaRecepciones as $rec)
                            @php
                                $cierre    = $rec->destemmingClosure ?? $rec->destemmingClousure ?? $rec->closure ?? null;
                                $pilon     = $cierre?->pilon ?? null;
                                $pilonNum  = $pilon?->number ?? ($cierre?->pilon_id ? 'PIL #' . $cierre->pilon_id : 'CIERRE #' . str_pad((string) ($rec->destemming_clousure_id ?? 0), 3, '0', STR_PAD_LEFT));
                                $gold      = (float) ($rec->weigth_gold ?? 0);
                                $damp      = (float) ($rec->weight_damp ?? 0);
                                $estadoTxt = $rec->status ?? 'En Proceso';
                                $cerrado   = $esFinalizado($rec);

                                $fechaFmt = '—';
                                if (!empty($rec->date_income)) {
                                    try {
                                        $fechaFmt = \Carbon\Carbon::parse($rec->date_income)->format('d/m/Y');
                                    } catch (\Throwable $e) {
                                        $fechaFmt = $rec->date_income;
                                    }
                                }
                            @endphp
                            <tr data-status="{{ $cerrado ? 'finalizado' : 'activo' }}"
                                data-search="{{ strtolower('rec #' . $rec->id . ' cierre #' . $rec->destemming_clousure_id . ' ' . $pilonNum . ' ' . $fechaFmt . ' ' . $gold . ' ' . $damp . ' ' . $estadoTxt) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $rec->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('drying_receptions.show', $rec->id) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                {{ $pilonNum }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">
                                                REC #{{ str_pad((string) $rec->id, 3, '0', STR_PAD_LEFT) }} · CIERRE #{{ str_pad((string) ($rec->destemming_clousure_id ?? 0), 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-600 font-medium">
                                    {{ $fechaFmt }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-bold text-slate-900">{{ number_format($gold, 2) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">lbs</span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-semibold text-slate-700">{{ number_format($damp, 2) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">lbs</span>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="dp-badge {{ $cerrado ? 'dp-badge-neutral' : 'dp-badge-success' }}">
                                        <span class="dp-badge-dot"></span>
                                        {{ $estadoTxt }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('drying_receptions.show', $rec->id) }}"
                                           title="Ver recepción"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('drying_receptions.edit', $rec->id) }}"
                                           title="Editar recepción"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('drying_receptions.destroy', $rec->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="la recepción #{{ $rec->id }} ({{ $pilonNum }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar recepción"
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
                                    <p class="text-sm font-semibold text-slate-700">No hay recepciones de secadero registradas todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el primer ingreso de tabaco a secadero.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaRecepciones, 'links') && $listaRecepciones->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaRecepciones->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-drying-receptions');
            const pills = document.querySelectorAll('.dp-status-pill');
            const rows = document.querySelectorAll('#dp-drying-receptions-table tbody tr[data-status]');
            let currentStatus = 'all';

            const applyFilter = () => {
                const term = (searchInput?.value || '').trim().toLowerCase();
                rows.forEach((row) => {
                    const matchStatus = currentStatus === 'all' || row.dataset.status === currentStatus;
                    const matchSearch = term === '' || (row.dataset.search || '').includes(term);
                    row.style.display = (matchStatus && matchSearch) ? '' : 'none';
                });
            };

            searchInput?.addEventListener('input', applyFilter);

            pills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    currentStatus = pill.dataset.filterStatus;
                    pills.forEach((p) => {
                        p.classList.remove('bg-white', 'text-slate-900', 'shadow-xs', 'font-bold');
                        p.classList.add('text-slate-600', 'font-semibold');
                    });
                    pill.classList.add('bg-white', 'text-slate-900', 'shadow-xs', 'font-bold');
                    pill.classList.remove('text-slate-600', 'font-semibold');
                    applyFilter();
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
