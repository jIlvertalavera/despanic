<x-app-layout>
    @php
        $receptions     = $lots_receptions ?? $lotsReceptions ?? $lots_Receptions ?? collect();
        $coleccion      = method_exists($receptions, 'getCollection') ? $receptions->getCollection() : $receptions;
        $totalRegistros = method_exists($receptions, 'total') ? $receptions->total() : $coleccion->count();
        $librasEnVista  = (float) $coleccion->sum('pounds_received');
        $productores    = $coleccion->pluck('producer')->filter()->unique()->count();
        $asignadosPilon = $coleccion->filter(fn ($l) => ($l->pilon_origins_count ?? $l->pilonOrigins()->count()) > 0)->count();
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
                    Recepción de Lotes
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Control de ingresos de tabaco desde finca, pesaje inicial, cortes y asignación a pilones.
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

                @if (Route::has('reports.receptions.pdf'))
                    <a href="{{ route('reports.receptions.pdf') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>PDF</span>
                    </a>
                @endif

                @if (Route::has('reports.receptions.excel'))
                    <a href="{{ route('reports.receptions.excel') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Excel</span>
                    </a>
                @endif

                <a href="{{ route('lots_receptions.create') }}" class="dp-btn dp-btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nuevo Lote</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Lotes Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Registrados en planta</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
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
                        <p class="text-xs text-slate-500 mt-1">Materia prima recibida</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Productores</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $productores }}</p>
                        <p class="text-xs text-slate-500 mt-1">Fincas en esta página</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">En Pilones</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $asignadosPilon }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Con trazabilidad activa</p>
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
                           id="dp-search-receptions"
                           placeholder="Buscar por lote, productor, origen o fecha..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <div class="flex items-center gap-1.5 bg-slate-200/70 p-1 rounded-xl self-start sm:self-auto">
                    <button type="button" data-filter-status="all"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-xs transition">
                        Todos
                    </button>
                    <button type="button" data-filter-status="asignado"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        En Pilón
                    </button>
                    <button type="button" data-filter-status="pendiente"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        Sin Asignar
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-receptions-table">
                    <thead>
                        <tr>
                            <th class="text-left">Lote / Productor</th>
                            <th class="text-left">Procedencia</th>
                            <th class="text-left">Fecha Ingreso</th>
                            <th class="text-right">Peso Recibido</th>
                            <th class="text-center">Trazabilidad</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($receptions as $lote)
                            @php
                                $fechaFmt     = $lote->date instanceof \Carbon\CarbonInterface
                                    ? $lote->date->format('d/m/Y')
                                    : ($lote->date ? \Carbon\Carbon::parse($lote->date)->format('d/m/Y') : '—');
                                $cantCortes   = $lote->lots_details_count ?? $lote->lotsDetails()->count();
                                $cantPilones  = $lote->pilon_origins_count ?? $lote->pilonOrigins()->count();
                                $estaAsignado = $cantPilones > 0;
                            @endphp
                            <tr data-status="{{ $estaAsignado ? 'asignado' : 'pendiente' }}"
                                data-search="{{ strtolower('lote #' . $lote->id . ' ' . $lote->producer . ' ' . $lote->origin . ' ' . $fechaFmt . ' ' . ($lote->remarks ?? '')) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $lote->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('lots_receptions.show', $lote->id) }}"
                                               class="font-bold text-slate-900 hover:text-blue-600 transition">
                                                {{ $lote->producer }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">LOTE #{{ str_pad((string) $lote->id, 3, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-slate-600 font-medium">
                                    {{ $lote->origin }}
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-600 font-medium">
                                    {{ $fechaFmt }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-bold text-slate-900">{{ number_format((float) $lote->pounds_received, 2) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">lbs</span>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <span class="px-2 py-1 rounded-md bg-slate-100 text-slate-600 text-[11px] font-semibold">
                                            {{ $cantCortes }} {{ $cantCortes === 1 ? 'corte' : 'cortes' }}
                                        </span>
                                        <span class="px-2 py-1 rounded-md {{ $estaAsignado ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} text-[11px] font-semibold">
                                            {{ $cantPilones }} {{ $cantPilones === 1 ? 'pilón' : 'pilones' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('lots_receptions.show', $lote->id) }}"
                                           title="Ver ficha del lote"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('lots_receptions.edit', $lote->id) }}"
                                           title="Editar lote"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('lots_receptions.destroy', $lote->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="el lote #{{ $lote->id }} ({{ $lote->producer }})">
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
                                    <p class="text-sm font-semibold text-slate-700">No hay recepciones de lotes registradas todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el primer ingreso de materia prima.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($receptions, 'links') && $receptions->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $receptions->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-receptions');
            const pills = document.querySelectorAll('.dp-status-pill');
            const rows = document.querySelectorAll('#dp-receptions-table tbody tr[data-status]');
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

            document.querySelectorAll('.dp-delete-form').forEach((form) => {
                form.addEventListener('submit', (e) => {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }
                    e.preventDefault();
                    const label = form.dataset.itemLabel || 'este lote';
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
