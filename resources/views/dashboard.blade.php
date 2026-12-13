<x-app-layout>
    @php
        $user = auth()->user();

        $totalLotes      = \App\Models\LotsReception::count();
        $librasRecibidas = (float) \App\Models\LotsReception::sum('pounds_received');

        $pilonesActivos  = \App\Models\Pilon::whereNotIn('status', ['Finalizado', 'Cerrado'])->count();
        $pilonesTotales  = \App\Models\Pilon::count();
        $pesoEnPilones   = (float) \App\Models\Pilon::sum('weight');

        $pesoGoldDespalillo = (float) \App\Models\DestemmingClousure::sum('peso_gold');
        $cierresDespalillo  = \App\Models\DestemmingClousure::count();

        $entradaHumeda = (float) \App\Models\ExitDrying::sum('humedity_weight_entry');
        $salidaSeca    = (float) \App\Models\ExitDrying::sum('weight_dry_exit');
        $mermaPromedio = $entradaHumeda > 0
            ? round((($entradaHumeda - $salidaSeca) / $entradaHumeda) * 100, 1)
            : 0.0;

        $totalPacas    = \App\Models\BalePackaging::count();
        $pesoPacas     = (float) \App\Models\BalePackaging::sum('net_weight');

        $alertasTermicas = \App\Models\Temperature::with('pilon')
            ->where('temperature_fahrenheit', '>=', 130)
            ->orderByDesc('date_time')
            ->take(5)
            ->get();

        $ultimasPacas = \App\Models\BalePackaging::orderByDesc('packing_date')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $ultimasActividades = \App\Models\Actividad::orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(6)
            ->get();
    @endphp

    <div class="py-7 px-4 sm:px-8 max-w-[1400px] mx-auto space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 border-b border-zinc-200">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">
                    Resumen de Operación
                </h1>
                <p class="text-sm text-zinc-500 mt-1">
                    Estado consolidado de trazabilidad y volúmenes en planta · {{ $user?->name ?? 'Usuario' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (Route::has('pilons.index') && $user && $user->hasAnyRole(['Administrador General', 'Encargado Pilones']))
                    <a href="{{ route('pilons.index') }}" class="dp-btn dp-btn-secondary">
                        Ver pilones
                    </a>
                @endif
                @if (Route::has('lots_receptions.create') && $user && $user->hasAnyRole(['Administrador General', 'Encargado Recepcion']))
                    <a href="{{ route('lots_receptions.create') }}" class="dp-btn dp-btn-primary">
                        + Nueva recepción
                    </a>
                @endif
            </div>
        </div>

        <div class="dp-card grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-zinc-200">
            <div class="p-5">
                <p class="text-xs font-medium text-zinc-500">Materia prima recibida</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1.5 dp-tabular">
                    {{ number_format($librasRecibidas, 2) }} <span class="text-xs font-normal text-zinc-400">lbs</span>
                </p>
                <p class="text-xs text-zinc-500 mt-1">{{ $totalLotes }} lotes registrados</p>
            </div>

            <div class="p-5">
                <p class="text-xs font-medium text-zinc-500">Pilones en proceso</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1.5 dp-tabular">
                    {{ $pilonesActivos }} <span class="text-sm font-normal text-zinc-400">/ {{ $pilonesTotales }}</span>
                </p>
                <p class="text-xs text-zinc-500 mt-1">{{ number_format($pesoEnPilones, 2) }} lbs en fermentación</p>
            </div>

            <div class="p-5">
                <p class="text-xs font-medium text-zinc-500">Merma promedio secado</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1.5 dp-tabular">
                    {{ number_format($mermaPromedio, 1) }}%
                </p>
                <p class="text-xs text-zinc-500 mt-1">{{ number_format($salidaSeca, 2) }} lbs secas</p>
            </div>

            <div class="p-5">
                <p class="text-xs font-medium text-zinc-500">Inventario en pacas</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1.5 dp-tabular">
                    {{ $totalPacas }} <span class="text-xs font-normal text-zinc-400">unidades</span>
                </p>
                <p class="text-xs text-zinc-500 mt-1">{{ number_format($pesoPacas, 2) }} lbs peso neto</p>
            </div>
        </div>

        <div class="dp-card overflow-hidden">
            <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-zinc-900">Áreas de la cadena productiva</h2>
                <span class="text-xs text-zinc-500">Acceso directo y reportes</span>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table">
                    <thead>
                        <tr>
                            <th class="text-left w-16">Fase</th>
                            <th class="text-left">Área operativa</th>
                            <th class="text-right">Indicador actual</th>
                            <th class="text-right">Volumen / Detalle</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Recepcion']))
                            <tr>
                                <td class="dp-mono text-xs font-semibold text-zinc-400">01</td>
                                <td>
                                    <p class="font-semibold text-zinc-900">Recepción de Materia Prima</p>
                                    <p class="text-xs text-zinc-500">Lotes de finca, pesaje inicial y cortes</p>
                                </td>
                                <td class="text-right dp-mono font-semibold text-zinc-900 whitespace-nowrap">{{ number_format($librasRecibidas, 2) }} lbs</td>
                                <td class="text-right text-xs text-zinc-500 whitespace-nowrap">{{ $totalLotes }} lotes</td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if (Route::has('reports.receptions.pdf'))
                                            <a href="{{ route('reports.receptions.pdf') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">PDF</a>
                                        @endif
                                        @if (Route::has('reports.receptions.excel'))
                                            <a href="{{ route('reports.receptions.excel') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">Excel</a>
                                        @endif
                                        <a href="{{ Route::has('receptions.menu') ? route('receptions.menu') : route('lots_receptions.index') }}" class="dp-btn dp-btn-primary py-1.5 px-3 text-xs">Abrir</a>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Pilones']))
                            <tr>
                                <td class="dp-mono text-xs font-semibold text-zinc-400">02</td>
                                <td>
                                    <p class="font-semibold text-zinc-900">Pilones y Fermentación</p>
                                    <p class="text-xs text-zinc-500">Armado, orígenes, temperaturas y virajes</p>
                                </td>
                                <td class="text-right dp-mono font-semibold text-zinc-900 whitespace-nowrap">{{ $pilonesActivos }} / {{ $pilonesTotales }} activos</td>
                                <td class="text-right text-xs text-zinc-500 whitespace-nowrap">{{ number_format($pesoEnPilones, 2) }} lbs</td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if (Route::has('reports.pilons.pdf'))
                                            <a href="{{ route('reports.pilons.pdf') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">PDF</a>
                                        @endif
                                        @if (Route::has('reports.pilons.excel'))
                                            <a href="{{ route('reports.pilons.excel') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">Excel</a>
                                        @endif
                                        <a href="{{ Route::has('pilons.menu') ? route('pilons.menu') : route('pilons.index') }}" class="dp-btn dp-btn-primary py-1.5 px-3 text-xs">Abrir</a>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Despalillo']))
                            <tr>
                                <td class="dp-mono text-xs font-semibold text-zinc-400">03</td>
                                <td>
                                    <p class="font-semibold text-zinc-900">Proceso de Despalillo</p>
                                    <p class="text-xs text-zinc-500">Preparación, entregas, cajones, vena y cierres</p>
                                </td>
                                <td class="text-right dp-mono font-semibold text-zinc-900 whitespace-nowrap">{{ number_format($pesoGoldDespalillo, 2) }} lbs gold</td>
                                <td class="text-right text-xs text-zinc-500 whitespace-nowrap">{{ $cierresDespalillo }} cierres</td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if (Route::has('reports.destemming.pdf'))
                                            <a href="{{ route('reports.destemming.pdf') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">PDF</a>
                                        @endif
                                        @if (Route::has('reports.destemming.excel'))
                                            <a href="{{ route('reports.destemming.excel') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">Excel</a>
                                        @endif
                                        <a href="{{ Route::has('destemmings.menu') ? route('destemmings.menu') : route('vein_destemmings.index') }}" class="dp-btn dp-btn-primary py-1.5 px-3 text-xs">Abrir</a>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Secadero']))
                            <tr>
                                <td class="dp-mono text-xs font-semibold text-zinc-400">04</td>
                                <td>
                                    <p class="font-semibold text-zinc-900">Secadero y Hornos</p>
                                    <p class="text-xs text-zinc-500">Recepción húmeda, ciclos de horno y salidas</p>
                                </td>
                                <td class="text-right dp-mono font-semibold text-zinc-900 whitespace-nowrap">{{ number_format($mermaPromedio, 1) }}% merma</td>
                                <td class="text-right text-xs text-zinc-500 whitespace-nowrap">{{ number_format($salidaSeca, 2) }} lbs secas</td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if (Route::has('reports.drying.pdf'))
                                            <a href="{{ route('reports.drying.pdf') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">PDF</a>
                                        @endif
                                        @if (Route::has('reports.drying.excel'))
                                            <a href="{{ route('reports.drying.excel') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">Excel</a>
                                        @endif
                                        <a href="{{ Route::has('dryings.menu') ? route('dryings.menu') : route('drying_receptions.index') }}" class="dp-btn dp-btn-primary py-1.5 px-3 text-xs">Abrir</a>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        @if ($user && $user->hasAnyRole(['Administrador General', 'Encargado Pacas']))
                            <tr>
                                <td class="dp-mono text-xs font-semibold text-zinc-400">05</td>
                                <td>
                                    <p class="font-semibold text-zinc-900">Empaque y Pacas</p>
                                    <p class="text-xs text-zinc-500">Composición final e inventario empacado</p>
                                </td>
                                <td class="text-right dp-mono font-semibold text-zinc-900 whitespace-nowrap">{{ $totalPacas }} pacas</td>
                                <td class="text-right text-xs text-zinc-500 whitespace-nowrap">{{ number_format($pesoPacas, 2) }} lbs netas</td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if (Route::has('reports.bales.pdf'))
                                            <a href="{{ route('reports.bales.pdf') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">PDF</a>
                                        @endif
                                        @if (Route::has('reports.bales.excel'))
                                            <a href="{{ route('reports.bales.excel') }}" class="dp-btn dp-btn-secondary py-1.5 px-2.5 text-xs">Excel</a>
                                        @endif
                                        <a href="{{ Route::has('bales.menu') ? route('bales.menu') : route('bale_packagings.index') }}" class="dp-btn dp-btn-primary py-1.5 px-3 text-xs">Abrir</a>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 dp-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Últimas pacas empacadas</h3>
                    @if (Route::has('bale_packagings.index') && $user && $user->hasAnyRole(['Administrador General', 'Encargado Pacas']))
                        <a href="{{ route('bale_packagings.index') }}" class="text-xs font-medium text-zinc-600 hover:text-zinc-900 underline">
                            Ver todas
                        </a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="dp-table">
                        <thead>
                            <tr>
                                <th class="text-left">Código</th>
                                <th class="text-left">Clase y origen</th>
                                <th class="text-right">Peso neto</th>
                                <th class="text-right">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ultimasPacas as $paca)
                                <tr>
                                    <td class="whitespace-nowrap">
                                        <span class="dp-mono font-semibold text-zinc-900">{{ $paca->bale_number }}</span>
                                        <p class="text-[11px] text-zinc-400">
                                            {{ optional($paca->packing_date)->format('d/m/Y') ?? $paca->packing_date }}
                                        </p>
                                    </td>
                                    <td>
                                        <p class="font-medium text-zinc-900">{{ $paca->class_name }}</p>
                                        <p class="text-xs text-zinc-500">
                                            {{ $paca->provenance }} · {{ $paca->pylon_origin ?: 'Sin pilón' }}
                                        </p>
                                    </td>
                                    <td class="text-right dp-mono font-medium text-zinc-900 whitespace-nowrap">
                                        {{ number_format((float) $paca->net_weight, 2) }} lbs
                                    </td>
                                    <td class="text-right whitespace-nowrap">
                                        <span class="dp-badge {{ $paca->status_bale === 'Despachada' ? 'dp-badge-neutral' : 'dp-badge-success' }}">
                                            {{ $paca->status_bale }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-xs text-zinc-400">
                                        No hay pacas registradas todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-5">
                <div class="dp-card overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-zinc-900">Control térmico crítico (≥ 130 °F)</h3>
                        <span class="dp-badge {{ $alertasTermicas->isNotEmpty() ? 'dp-badge-danger' : 'dp-badge-success' }}">
                            {{ $alertasTermicas->count() }} {{ $alertasTermicas->count() === 1 ? 'registro' : 'registros' }}
                        </span>
                    </div>

                    <div class="divide-y divide-zinc-100">
                        @forelse ($alertasTermicas as $alerta)
                            <div class="px-5 py-3 flex items-center justify-between">
                                <div>
                                    <p class="dp-mono text-xs font-semibold text-zinc-900">
                                        {{ $alerta->pilon?->number ?? 'Pilón #' . $alerta->pilon_id }}
                                    </p>
                                    <p class="text-[11px] text-zinc-500">
                                        {{ optional($alerta->date_time)->format('d/m/Y H:i') ?? $alerta->date_time }}
                                    </p>
                                </div>
                                <span class="dp-mono text-sm font-bold text-red-700">
                                    {{ number_format((float) $alerta->temperature_fahrenheit, 1) }} °F
                                </span>
                            </div>
                        @empty
                            <div class="px-5 py-4 text-xs text-zinc-500">
                                Ningún pilón supera actualmente el umbral de 130 °F.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="dp-card overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-zinc-900">Actividad reciente</h3>
                        <span class="text-xs text-zinc-400">Bitácora</span>
                    </div>

                    <div class="divide-y divide-zinc-100">
                        @forelse ($ultimasActividades as $act)
                            <div class="px-5 py-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-zinc-800 truncate">{{ $act->usuario_nombre }}</p>
                                    <span class="text-[11px] text-zinc-400 flex-shrink-0">{{ $act->area }}</span>
                                </div>
                                <p class="text-xs text-zinc-600 mt-0.5 leading-snug">{{ $act->descripcion }}</p>
                                <p class="dp-mono text-[10px] text-zinc-400 mt-1">
                                    {{ optional($act->created_at)->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        @empty
                            <div class="px-5 py-4 text-xs text-zinc-400">
                                Sin actividad registrada todavía.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>