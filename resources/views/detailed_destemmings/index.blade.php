<x-app-layout>
    @php
        $listaDetalles  = $detailed_destemmings ?? $detailedDestemmings ?? $detailed_destemming ?? $details ?? $records ?? collect();
        $coleccion      = method_exists($listaDetalles, 'getCollection') ? $listaDetalles->getCollection() : $listaDetalles;
        $totalRegistros = method_exists($listaDetalles, 'total') ? $listaDetalles->total() : $coleccion->count();

        $resolverClase = function ($item) {
            $rel = $item->tobaccoClass
                ?? $item->tobacco_class
                ?? $item->tobaccoCategory
                ?? $item->tobacco_category
                ?? (is_object($item->class ?? null) ? $item->class : null)
                ?? null;

            $nombre = $rel?->name
                ?? $rel?->nombre
                ?? $rel?->description
                ?? $rel?->title
                ?? $item->tobacco_class_name
                ?? $item->class_name
                ?? (is_string($item->class ?? null) ? $item->class : null)
                ?? $item->type
                ?? null;

            $nombre = is_string($nombre) ? trim($nombre) : '';
            return $nombre !== '' ? $nombre : null;
        };

        $resolverLibras = function ($item) {
            foreach (['pounds', 'weight', 'weight_lbs', 'pounds_destemmed', 'destemmed_pounds', 'net_pounds', 'total_pounds', 'quantity'] as $col) {
                $val = $item->{$col} ?? null;
                if ($val !== null && $val !== '' && is_numeric($val)) {
                    return (float) $val;
                }
            }
            return 0.0;
        };

        $librasEnVista  = (float) $coleccion->sum(fn ($d) => $resolverLibras($d));
        $entregasUnicas = $coleccion->pluck('destemming_delivery_id')->filter()->unique()->count();
        $clasesUnicas   = $coleccion->map(fn ($d) => $resolverClase($d))->filter()->unique()->count();

        $routePrefix    = Route::has('detailed_destemmings.create') ? 'detailed_destemmings' : 'detailed_destemming';

        $pdfRoute = collect(['reports.detailed_destemmings.pdf', 'detailed_destemmings.pdf', 'reports.destemming.pdf'])
            ->first(fn ($r) => Route::has($r));
        $excelRoute = collect(['reports.detailed_destemmings.excel', 'detailed_destemmings.excel', 'reports.destemming.excel'])
            ->first(fn ($r) => Route::has($r));
    @endphp

    <div class="py-7 px-4 sm:px-8 max-w-[1440px] mx-auto space-y-6">

        {{-- Encabezado --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600">
                    <span>Área 03</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-slate-500">Proceso de Despalillo</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mt-1">
                    Despalillo Detallado
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Clasificación por clase de tabaco y pesaje por entrega base.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Route::has('destemming.menu'))
                    <a href="{{ route('destemming.menu') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @elseif (Route::has('destemmings.menu'))
                    <a href="{{ route('destemmings.menu') }}" class="dp-btn dp-btn-secondary">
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

                <a href="{{ route($routePrefix . '.create') }}" class="dp-btn dp-btn-primary">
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Libras en Vista</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Entregas Base</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $entregasUnicas }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Con desglose activo</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Clases en Vista</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $clasesUnicas }}</p>
                        <p class="text-xs text-slate-500 mt-1">Clases de tabaco en vista</p>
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
                           id="dp-search-detailed-destemmings"
                           placeholder="Buscar por entrega, pilón, clase o libras..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <span class="text-xs font-medium text-slate-500">
                    {{ $coleccion->count() }} {{ $coleccion->count() === 1 ? 'registro en vista' : 'registros en vista' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-detailed-destemmings-table">
                    <thead>
                        <tr>
                            <th class="text-left">Entrega Base</th>
                            <th class="text-left">Pilón Origen</th>
                            <th class="text-center">Clase de Tabaco</th>
                            <th class="text-right">Libras</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaDetalles as $detalle)
                            @php
                                $entrega   = $detalle->destemmingDelivery ?? $detalle->delivery ?? null;
                                $pilon     = $entrega?->pilon ?? null;
                                $pilonNum  = $pilon?->number ?? ($entrega?->pilon_id ? 'PIL #' . $entrega->pilon_id : '—');
                                $claseTxt  = $resolverClase($detalle) ?? '—';
                                $libras    = $resolverLibras($detalle);

                                $fechaEntrega = '';
                                if (!empty($entrega?->delivery_date)) {
                                    try {
                                        $fechaEntrega = \Carbon\Carbon::parse($entrega->delivery_date)->format('d/m/Y');
                                    } catch (\Throwable $e) {
                                        $fechaEntrega = $entrega->delivery_date;
                                    }
                                }
                            @endphp
                            <tr data-search="{{ strtolower('detalle #' . $detalle->id . ' entrega #' . $detalle->destemming_delivery_id . ' ' . $pilonNum . ' ' . $claseTxt . ' ' . $libras . ' ' . $fechaEntrega) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $detalle->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route($routePrefix . '.show', $detalle->id) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                ENTREGA #{{ str_pad((string) $detalle->destemming_delivery_id, 3, '0', STR_PAD_LEFT) }}
                                            </a>
                                            <p class="text-[11px] text-slate-400">
                                                {{ $fechaEntrega ? 'Fecha ' . $fechaEntrega : 'DETALLE #' . str_pad((string) $detalle->id, 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs font-semibold text-slate-700">
                                    {{ $pilonNum }}
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="dp-badge dp-badge-info">
                                        <span class="dp-badge-dot"></span>
                                        {{ $claseTxt }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-bold text-slate-900">{{ number_format($libras, 2) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">lbs</span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route($routePrefix . '.show', $detalle->id) }}"
                                           title="Ver detalle"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route($routePrefix . '.edit', $detalle->id) }}"
                                           title="Editar detalle"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route($routePrefix . '.destroy', $detalle->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="el detalle #{{ $detalle->id }} ({{ $claseTxt }})">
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
                                    <p class="text-sm font-semibold text-slate-700">No hay registros de despalillo detallado todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando la clase de tabaco y el peso por entrega base.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaDetalles, 'links') && $listaDetalles->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaDetalles->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-detailed-destemmings');
            const rows = document.querySelectorAll('#dp-detailed-destemmings-table tbody tr[data-search]');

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
