<x-app-layout>
    @php
        $listaPilones   = $pilons ?? $pilonList ?? $records ?? collect();
        $coleccion      = method_exists($listaPilones, 'getCollection') ? $listaPilones->getCollection() : $listaPilones;
        $totalRegistros = method_exists($listaPilones, 'total') ? $listaPilones->total() : $coleccion->count();
        $librasEnVista  = (float) $coleccion->sum('weight');

        $esCerrado = fn ($item) => in_array(
            mb_strtolower(trim((string) ($item->status ?? ''))),
            ['finalizado', 'cerrado', 'inactivo', 'terminado'],
            true
        );

        $pilonesActivos  = $coleccion->reject($esCerrado)->count();
        $pilonesCerrados = $coleccion->filter($esCerrado)->count();
    @endphp

    <div class="py-7 px-4 sm:px-8 max-w-[1440px] mx-auto space-y-6">

        {{-- Encabezado --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600">
                    <span>Área 02</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-slate-500">Pilones y Fermentación</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mt-1">
                    Control de Pilones
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Gestión de armado, pesaje, estado de fermentación y trazabilidad de pilones en planta.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Route::has('pilons.menu'))
                    <a href="{{ route('pilons.menu') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @endif

                @if (Route::has('reports.pilons.pdf'))
                    <a href="{{ route('reports.pilons.pdf') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>PDF</span>
                    </a>
                @endif

                @if (Route::has('reports.pilons.excel'))
                    <a href="{{ route('reports.pilons.excel') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Excel</span>
                    </a>
                @endif

                <a href="{{ route('pilons.create') }}" class="dp-btn dp-btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nuevo Pilón</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pilones Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Registrados en planta</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso en Vista</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($librasEnVista, 2) }} <span class="text-sm font-semibold text-slate-400">lbs</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Acumulado en página</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pilones Activos</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $pilonesActivos }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">En fermentación activa</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Finalizados</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $pilonesCerrados }}</p>
                        <p class="text-xs text-slate-500 mt-1">Ciclo completado</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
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
                           id="dp-search-pilons"
                           placeholder="Buscar por número de pilón, fecha o estado..."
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
                        Activos
                    </button>
                    <button type="button" data-filter-status="cerrado"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        Finalizados
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-pilons-table">
                    <thead>
                        <tr>
                            <th class="text-left">Pilón</th>
                            <th class="text-left">Fecha Armado</th>
                            <th class="text-right">Peso Total</th>
                            <th class="text-center">Seguimiento</th>
                            <th class="text-center">Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaPilones as $pilon)
                            @php
                                $codigoPilon = $pilon->number ?? ('PIL-' . str_pad((string) $pilon->id, 3, '0', STR_PAD_LEFT));
                                $fechaFmt    = '—';
                                if (!empty($pilon->assembly_date)) {
                                    try {
                                        $fechaFmt = \Carbon\Carbon::parse($pilon->assembly_date)->format('d/m/Y');
                                    } catch (\Throwable $e) {
                                        $fechaFmt = $pilon->assembly_date;
                                    }
                                }

                                $cantOrigenes = $pilon->pilon_origins_count
                                    ?? (method_exists($pilon, 'pilonOrigins') ? $pilon->pilonOrigins()->count() : 0);
                                $cantTemps = $pilon->temperatures_count
                                    ?? (method_exists($pilon, 'temperatures') ? $pilon->temperatures()->count() : 0);

                                $cerrado   = $esCerrado($pilon);
                                $estadoTxt = $pilon->status ?? 'Activo';
                            @endphp
                            <tr data-status="{{ $cerrado ? 'cerrado' : 'activo' }}"
                                data-search="{{ strtolower('pilon #' . $pilon->id . ' ' . $codigoPilon . ' ' . $fechaFmt . ' ' . $estadoTxt) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $pilon->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('pilons.show', $pilon->id) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                {{ $codigoPilon }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">PILÓN #{{ str_pad((string) $pilon->id, 3, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-600 font-medium">
                                    {{ $fechaFmt }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-bold text-slate-900">{{ number_format((float) ($pilon->weight ?? 0), 2) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">lbs</span>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <span class="px-2 py-1 rounded-md bg-slate-100 text-slate-600 text-[11px] font-semibold">
                                            {{ $cantOrigenes }} {{ $cantOrigenes === 1 ? 'lote' : 'lotes' }}
                                        </span>
                                        <span class="px-2 py-1 rounded-md {{ $cantTemps > 0 ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-500' }} text-[11px] font-semibold">
                                            {{ $cantTemps }} {{ $cantTemps === 1 ? 'lectura' : 'lecturas' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="dp-badge {{ $cerrado ? 'dp-badge-neutral' : 'dp-badge-success' }}">
                                        <span class="dp-badge-dot"></span>
                                        {{ $estadoTxt }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('pilons.show', $pilon->id) }}"
                                           title="Ver ficha del pilón"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('pilons.edit', $pilon->id) }}"
                                           title="Editar pilón"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('pilons.destroy', $pilon->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="el pilón {{ $codigoPilon }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar pilón"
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
                                    <p class="text-sm font-semibold text-slate-700">No hay pilones registrados todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el armado del primer pilón de fermentación.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaPilones, 'links') && $listaPilones->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaPilones->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-pilons');
            const pills = document.querySelectorAll('.dp-status-pill');
            const rows = document.querySelectorAll('#dp-pilons-table tbody tr[data-status]');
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
