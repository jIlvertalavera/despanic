<x-app-layout>
    @php
        $details        = $lots_details ?? $lotsDetails ?? $lots_Details ?? collect();
        $coleccion      = method_exists($details, 'getCollection') ? $details->getCollection() : $details;
        $totalRegistros = method_exists($details, 'total') ? $details->total() : $coleccion->count();
        $librasEnVista  = (float) $coleccion->sum('pounds');
        $lotesUnicos    = $coleccion->pluck('lots_reception_id')->filter()->unique()->count();
        $calidades      = $coleccion->pluck('quality')->filter()->unique()->count();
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
                    Detalles de Lote
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Clasificación por número de corte, calidad de hoja y peso desglosado por lote recibido.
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

                @if (Route::has('lots_receptions.index'))
                    <a href="{{ route('lots_receptions.index') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>Ver Lotes</span>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Cortes Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Registros clasificados</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso en Vista</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($librasEnVista, 2) }} <span class="text-sm font-semibold text-slate-400">lbs</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Suma de cortes</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Lotes Cubiertos</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $lotesUnicos }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Con desglose activo</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Calidades</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $calidades }}</p>
                        <p class="text-xs text-slate-500 mt-1">Categorías en vista</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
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
                           id="dp-search-lots-details"
                           placeholder="Buscar por lote, productor, corte o calidad..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <span class="text-xs font-medium text-slate-500">
                    {{ $coleccion->count() }} {{ $coleccion->count() === 1 ? 'registro en vista' : 'registros en vista' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-lots-details-table">
                    <thead>
                        <tr>
                            <th class="text-left">Lote / Productor</th>
                            <th class="text-left">Corte</th>
                            <th class="text-center">Calidad</th>
                            <th class="text-right">Peso</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($details as $det)
                            @php
                                $lote   = $det->lotsReception ?? null;
                                $prod   = $lote?->producer ?? 'Lote #' . $det->lots_reception_id;
                                $origen = $lote?->origin ?? 'Sin procedencia';
                            @endphp
                            <tr data-search="{{ strtolower('id #' . $det->id . ' lote #' . $det->lots_reception_id . ' ' . $prod . ' ' . $origen . ' ' . $det->cut_number . ' ' . $det->quality) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $det->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('lots_details.show', $det->id) }}"
                                               class="font-bold text-slate-900 hover:text-blue-600 transition">
                                                {{ $prod }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">
                                                LOTE #{{ str_pad((string) $det->lots_reception_id, 3, '0', STR_PAD_LEFT) }} · {{ $origen }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $det->cut_number }}
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="dp-badge dp-badge-info">
                                        <span class="dp-badge-dot"></span>
                                        {{ $det->quality }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-bold text-slate-900">{{ number_format((float) $det->pounds, 2) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">lbs</span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('lots_details.show', $det->id) }}"
                                           title="Ver detalle"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('lots_details.edit', $det->id) }}"
                                           title="Editar detalle"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('lots_details.destroy', $det->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="el detalle #{{ $det->id }} ({{ $det->cut_number }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar detalle"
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
                                <td colspan="5" class="py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">No hay detalles de lote registrados todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el primer corte y clasificación de un lote.</p>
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
            const searchInput = document.getElementById('dp-search-lots-details');
            const rows = document.querySelectorAll('#dp-lots-details-table tbody tr[data-search]');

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
