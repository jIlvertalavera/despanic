<x-app-layout>
    @php
        $listaHornos    = $oven_hornos ?? $ovenHornos ?? $hornos ?? $records ?? collect();
        $coleccion      = method_exists($listaHornos, 'getCollection') ? $listaHornos->getCollection() : $listaHornos;
        $totalRegistros = method_exists($listaHornos, 'total') ? $listaHornos->total() : $coleccion->count();

        $tempPromedio   = $coleccion->whereNotNull('average_temperature')->count() > 0
            ? (float) $coleccion->whereNotNull('average_temperature')->avg('average_temperature')
            : 0.0;
        $horasTotales   = (float) $coleccion->sum('scheduled_hours');
        $recepcionesTot = class_exists(\App\Models\OvenHorno::class)
            ? \App\Models\OvenHorno::whereNotNull('drying_reception_id')->count()
            : $coleccion->whereNotNull('drying_reception_id')->count();

        $pdfRoute = collect(['reports.oven_hornos.pdf', 'oven_hornos.pdf', 'reports.dryings.pdf'])
            ->first(fn ($r) => Route::has($r));
        $excelRoute = collect(['reports.oven_hornos.excel', 'oven_hornos.excel', 'reports.dryings.excel'])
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
                    Control de Horno
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Monitoreo de ciclos de horneado, horarios, horas programadas y temperatura promedio.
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

                <a href="{{ route('oven_hornos.create') }}" class="dp-btn dp-btn-primary whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nuevo Ciclo</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Ciclos Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Registrados en horno</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Temp. Promedio</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($tempPromedio, 1) }} <span class="text-sm font-semibold text-slate-400">°C</span>
                        </p>
                        <p class="text-xs text-amber-600 font-semibold mt-1">Promedio en vista</p>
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Horas Programadas</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">
                            {{ number_format($horasTotales, 1) }} <span class="text-sm font-semibold text-slate-400">hrs</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Acumulado en vista</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Recepciones</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $recepcionesTot }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Vinculadas a horno</p>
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
                           id="dp-search-ovens"
                           placeholder="Buscar por ciclo, recepción, horario, temperatura u observaciones..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <span class="text-xs font-medium text-slate-500">
                    {{ $coleccion->count() }} {{ $coleccion->count() === 1 ? 'registro en vista' : 'registros en vista' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-ovens-table">
                    <thead>
                        <tr>
                            <th class="text-left">Ciclo / Recepción</th>
                            <th class="text-left">Horario (Inicio - Fin)</th>
                            <th class="text-center">Horas Prog.</th>
                            <th class="text-right">Temp. Promedio</th>
                            <th class="text-left">Observaciones</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaHornos as $horno)
                            @php
                                $inicio = !empty($horno->start_time) ? substr((string) $horno->start_time, 0, 5) : '—';
                                $fin    = !empty($horno->end_time) ? substr((string) $horno->end_time, 0, 5) : '—';
                                $horas  = (float) ($horno->scheduled_hours ?? 0);
                                $temp   = (float) ($horno->average_temperature ?? 0);
                                $obs    = trim((string) ($horno->observations ?? ''));
                            @endphp
                            <tr data-search="{{ strtolower('horno #' . $horno->id . ' rec #' . $horno->drying_reception_id . ' ' . $inicio . ' ' . $fin . ' ' . $horas . ' ' . $temp . ' ' . $obs) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $horno->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('oven_hornos.show', $horno->id) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                CICLO #{{ str_pad((string) $horno->id, 3, '0', STR_PAD_LEFT) }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">
                                                REC #{{ str_pad((string) ($horno->drying_reception_id ?? 0), 3, '0', STR_PAD_LEFT) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap dp-mono text-xs text-slate-700 font-medium">
                                    {{ $inicio }} <span class="text-slate-400">→</span> {{ $fin }}
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold dp-mono">
                                        {{ number_format($horas, 1) }} hrs
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-bold dp-mono">
                                        {{ number_format($temp, 1) }} °C
                                    </span>
                                </td>

                                <td class="text-slate-600 text-xs max-w-xs">
                                    <p class="truncate" title="{{ $obs ?: 'Sin observaciones' }}">
                                        {{ $obs !== '' ? \Illuminate\Support\Str::limit($obs, 50) : '—' }}
                                    </p>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('oven_hornos.show', $horno->id) }}"
                                           title="Ver ciclo"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('oven_hornos.edit', $horno->id) }}"
                                           title="Editar ciclo"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('oven_hornos.destroy', $horno->id) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              data-item-label="el ciclo de horno #{{ $horno->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar ciclo"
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
                                    <p class="text-sm font-semibold text-slate-700">No hay ciclos de control de horno registrados todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el primer ciclo de secado en horno.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaHornos, 'links') && $listaHornos->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaHornos->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-ovens');
            const rows = document.querySelectorAll('#dp-ovens-table tbody tr[data-search]');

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
