<x-app-layout>
    @php
        $details         = $lots_details ?? $lotsDetails ?? $lotDetails ?? collect();
        $coleccion       = method_exists($details, 'getCollection') ? $details->getCollection() : $details;
        $totalRegistros  = method_exists($details, 'total') ? $details->total() : $coleccion->count();
        $librasEnVista   = (float) $coleccion->sum(fn ($d) => (float) ($d->pounds ?? $d->pounds_in_bags ?? $d->bags_pounds ?? 0));
        $lotesUnicos     = $coleccion->pluck('lots_reception_id')->filter()->unique()->count();
        $calidadesFiltro = $coleccion->map(fn ($d) => trim((string) ($d->quality ?? '')))->filter()->unique()->values();
        $calidadesUnicas = $calidadesFiltro->count();

        $pdfRoute = Route::has('reports.lots_details.pdf')
            ? route('reports.lots_details.pdf')
            : (Route::has('reports.receptions.pdf') ? route('reports.receptions.pdf') : null);

        $excelRoute = Route::has('reports.lots_details.excel')
            ? route('reports.lots_details.excel')
            : (Route::has('reports.receptions.excel') ? route('reports.receptions.excel') : null);
    @endphp

    <div class="py-7 px-4 sm:px-8 max-w-[1440px] mx-auto space-y-6">

        {{-- Encabezado --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600">
                    <span>Área 01</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-slate-500">Recepción de Materia Prima</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mt-1">
                    Detalle de Lotes
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Control de cortes, pesaje en libras por bolsa y clasificación de calidad de cada recepción.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Route::has('receptions.menu'))
                    <a href="{{ route('receptions.menu') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @endif

                @if ($pdfRoute)
                    <a href="{{ $pdfRoute }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>PDF</span>
                    </a>
                @endif

                @if ($excelRoute)
                    <a href="{{ $excelRoute }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Excel</span>
                    </a>
                @endif

                <a href="{{ route('lots_details.create') }}" class="dp-btn dp-btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nuevo Detalle</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Detalles Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Cortes registrados en planta</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Libras en Vista</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($librasEnVista, 2) }} <span class="text-sm font-semibold text-slate-400">lbs</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Peso en bolsas detallado</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Lotes Asociados</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $lotesUnicos }}</p>
                        <p class="text-xs text-slate-500 mt-1">Recepciones en esta página</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Calidades</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $calidadesUnicas }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Clasificaciones en vista</p>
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
                           id="dp-search-details"
                           placeholder="Buscar por lote, productor, corte o calidad..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <div class="flex flex-wrap items-center gap-1.5 bg-slate-200/70 p-1 rounded-xl self-start sm:self-auto">
                    <button type="button" data-filter-quality="all"
                            class="dp-quality-pill px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-xs transition">
                        Todos
                    </button>
                    @foreach ($calidadesFiltro as $calidadItem)
                        <button type="button" data-filter-quality="{{ strtolower($calidadItem) }}"
                                class="dp-quality-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                            {{ $calidadItem }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-details-table">
                    <thead>
                        <tr>
                            <th class="text-left">Lote / Productor</th>
                            <th class="text-left">N° de Corte</th>
                            <th class="text-left">Fecha Registro</th>
                            <th class="text-right">Libras (Bolsas)</th>
                            <th class="text-center">Calidad</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($details as $detail)
                            @php
                                $reception  = $detail->lotsReception ?? $detail->lotReception ?? $detail->lots_reception ?? null;
                                $loteId     = $reception?->id ?? $detail->lots_reception_id ?? $detail->id;
                                $productor  = $reception?->producer ?? 'Productor no especificado';
                                $corte      = $detail->cut_number ?? $detail->cut ?? '—';
                                $libras     = (float) ($detail->pounds ?? $detail->pounds_in_bags ?? $detail->bags_pounds ?? 0);
                                $calidad    = trim((string) ($detail->quality ?? 'Sin especificar'));
                                $fechaRaw   = $reception?->date ?? $detail->created_at;
                                $fechaFmt   = $fechaRaw instanceof \Carbon\CarbonInterface
                                    ? $fechaRaw->format('d/m/Y')
                                    : ($fechaRaw ? \Carbon\Carbon::parse($fechaRaw)->format('d/m/Y') : '—');
                            @endphp
                            <tr data-quality="{{ strtolower($calidad) }}"
                                data-search="{{ strtolower('detalle #' . $detail->id . ' lote #' . $loteId . ' ' . $productor . ' corte ' . $corte . ' ' . $calidad . ' ' . $fechaFmt) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $detail->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('lots_details.show', $detail->id) }}"
                                               class="font-bold text-slate-900 hover:text-blue-600 transition">
                                                {{ $productor }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">
                                                LOTE #{{ str_pad((string) $loteId, 3, '0', STR_PAD_LEFT) }} · DET #{{ str_pad((string) $detail->id, 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">
                                        Corte {{ $corte }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-600 font-medium">
                                    {{ $fechaFmt }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-bold text-slate-900">{{ number_format($libras, 2) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">lbs</span>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                        {{ $calidad }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('lots_details.show', $detail->id) }}"
                                           title="Ver detalle del lote"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('lots_details.edit', $detail->id) }}"
                                           title="Editar detalle"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('lots_details.destroy', $detail->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="el detalle #{{ $detail->id }} (Lote #{{ $loteId }} · Corte {{ $corte }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Enviar a la papelera"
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
                                    <p class="text-sm font-semibold text-slate-700">No hay detalles de lotes registrados todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el primer corte o pesaje en bolsas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($details, 'links') && $details->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $details->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-details');
            const pills = document.querySelectorAll('.dp-quality-pill');
            const rows = document.querySelectorAll('#dp-details-table tbody tr[data-quality]');
            let currentQuality = 'all';

            const applyFilter = () => {
                const term = (searchInput?.value || '').trim().toLowerCase();
                rows.forEach((row) => {
                    const matchQuality = currentQuality === 'all' || row.dataset.quality === currentQuality;
                    const matchSearch = term === '' || (row.dataset.search || '').includes(term);
                    row.style.display = (matchQuality && matchSearch) ? '' : 'none';
                });
            };

            searchInput?.addEventListener('input', applyFilter);

            pills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    currentQuality = pill.dataset.filterQuality;
                    pills.forEach((p) => {
                        p.classList.remove('bg-white', 'text-slate-900', 'shadow-xs', 'font-bold');
                        p.classList.add('text-slate-600', 'font-semibold');
                    });
                    pill.classList.add('bg-white', 'text-slate-900', 'shadow-xs', 'font-bold');
                    pill.classList.remove('text-slate-600', 'font-semibold');
                    applyFilter();
                });
            });

            document.querySelectorAll('.dp-delete-form').forEach((form) => {
                form.addEventListener('submit', (e) => {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }
                    e.preventDefault();
                    const label = form.dataset.itemLabel || 'este detalle';
                    const btn = form.querySelector('button[type="submit"]');

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: '¿Enviar a la papelera?',
                            text: `Se enviará ${label} a la papelera.`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#DC2626',
                            cancelButtonColor: '#0F172A',
                            confirmButtonText: 'Mover a papelera',
                            cancelButtonText: 'Cancelar',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.dataset.confirmed = 'true';
                                if (btn) {
                                    btn.disabled = true;
                                    btn.innerHTML = '<span class="dp-spinner"></span>';
                                }
                                form.submit();
                            }
                        });
                    } else if (window.confirm(`¿Enviar ${label} a la papelera?`)) {
                        form.dataset.confirmed = 'true';
                        if (btn) {
                            btn.disabled = true;
                        }
                        form.submit();
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
