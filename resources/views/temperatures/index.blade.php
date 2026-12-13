<x-app-layout>
    @php
        $listaTemps     = $temperatures ?? $temps ?? $records ?? collect();
        $coleccion      = method_exists($listaTemps, 'getCollection') ? $listaTemps->getCollection() : $listaTemps;
        $totalRegistros = method_exists($listaTemps, 'total') ? $listaTemps->total() : $coleccion->count();

        $valoresTemp    = $coleccion->pluck('temperature_fahrenheit')->filter(fn ($v) => is_numeric($v));
        $promedioTemp   = $valoresTemp->count() > 0 ? (float) $valoresTemp->avg() : 0;
        $maximaTemp     = $valoresTemp->count() > 0 ? (float) $valoresTemp->max() : 0;
        $pilonesUnicos  = $coleccion->pluck('pilon_id')->filter()->unique()->count();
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
                    Control de Temperaturas
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Monitoreo térmico en grados Fahrenheit (°F) para control de fermentación y prevención de sobrecalentamiento.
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

                @if (Route::has('pilons.index'))
                    <a href="{{ route('pilons.index') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Ver Pilones</span>
                    </a>
                @endif

                @if (Route::has('reports.temperatures.pdf'))
                    <a href="{{ route('reports.temperatures.pdf') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>PDF</span>
                    </a>
                @endif

                @if (Route::has('reports.temperatures.excel'))
                    <a href="{{ route('reports.temperatures.excel') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Excel</span>
                    </a>
                @endif

                <a href="{{ route('temperatures.create') }}" class="dp-btn dp-btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nueva Lectura</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Lecturas Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Mediciones registradas</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Promedio en Vista</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($promedioTemp, 1) }} <span class="text-sm font-semibold text-slate-400">°F</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Media térmica actual</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v10.55A4 4 0 1014 17V3a2 2 0 10-4 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pico Máximo</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($maximaTemp, 1) }} <span class="text-sm font-semibold text-slate-400">°F</span>
                        </p>
                        <p class="text-xs {{ $maximaTemp > 130 ? 'text-rose-600 font-semibold' : 'text-slate-500' }} mt-1">
                            {{ $maximaTemp > 130 ? 'Revisar virado de pilón' : 'Dentro de rango seguro' }}
                        </p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pilones Monitoreados</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $pilonesUnicos }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Con seguimiento activo</p>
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
                           id="dp-search-temperatures"
                           placeholder="Buscar por pilón, fecha, hora o temperatura..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <div class="flex items-center gap-1.5 bg-slate-200/70 p-1 rounded-xl self-start sm:self-auto">
                    <button type="button" data-filter-status="all"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-xs transition">
                        Todos
                    </button>
                    <button type="button" data-filter-status="optima"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        Óptima
                    </button>
                    <button type="button" data-filter-status="alta"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        Alta (&gt;130°F)
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-temperatures-table">
                    <thead>
                        <tr>
                            <th class="text-left">Pilón</th>
                            <th class="text-left">Fecha y Hora</th>
                            <th class="text-right">Temperatura (°F)</th>
                            <th class="text-right">Equivalente (°C)</th>
                            <th class="text-center">Rango Térmico</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaTemps as $temp)
                            @php
                                $pilon    = $temp->pilon ?? null;
                                $pilonNum = $pilon?->number ?? ('PIL #' . $temp->pilon_id);
                                $tempF    = (float) ($temp->temperature_fahrenheit ?? 0);
                                $tempC    = ($tempF - 32) * 5 / 9;

                                $fechaFmt = '—';
                                if (!empty($temp->date_time)) {
                                    try {
                                        $fechaFmt = \Carbon\Carbon::parse($temp->date_time)->format('d/m/Y H:i');
                                    } catch (\Throwable $e) {
                                        $fechaFmt = $temp->date_time;
                                    }
                                }

                                if ($tempF > 130) {
                                    $rangoKey   = 'alta';
                                    $rangoLabel = 'Alta · Virar';
                                    $rangoBadge = 'bg-rose-50 text-rose-700';
                                } elseif ($tempF < 105) {
                                    $rangoKey   = 'baja';
                                    $rangoLabel = 'Baja';
                                    $rangoBadge = 'bg-amber-50 text-amber-700';
                                } else {
                                    $rangoKey   = 'optima';
                                    $rangoLabel = 'Óptima';
                                    $rangoBadge = 'bg-emerald-50 text-emerald-700';
                                }
                            @endphp
                            <tr data-status="{{ $rangoKey }}"
                                data-search="{{ strtolower('lectura #' . $temp->id . ' ' . $pilonNum . ' ' . $fechaFmt . ' ' . $tempF . ' ' . $rangoLabel) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $temp->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('temperatures.show', $temp->id) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                {{ $pilonNum }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">
                                                LECTURA #{{ str_pad((string) $temp->id, 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-600 font-medium">
                                    {{ $fechaFmt }}
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-bold text-slate-900">{{ number_format($tempF, 1) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">°F</span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="dp-mono font-semibold text-slate-600">{{ number_format($tempC, 1) }}</span>
                                    <span class="text-xs text-slate-400 font-medium ml-0.5">°C</span>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md {{ $rangoBadge }} text-[11px] font-semibold">
                                        {{ $rangoLabel }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('temperatures.show', $temp->id) }}"
                                           title="Ver lectura"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('temperatures.edit', $temp->id) }}"
                                           title="Editar lectura"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('temperatures.destroy', $temp->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="la lectura #{{ $temp->id }} ({{ $pilonNum }} · {{ number_format($tempF, 1) }} °F)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar lectura"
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
                                    <p class="text-sm font-semibold text-slate-700">No hay lecturas de temperatura registradas todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando la primera toma térmica de un pilón.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaTemps, 'links') && $listaTemps->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaTemps->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-temperatures');
            const pills = document.querySelectorAll('.dp-status-pill');
            const rows = document.querySelectorAll('#dp-temperatures-table tbody tr[data-status]');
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
