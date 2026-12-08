<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-7xl mx-auto space-y-8">

            {{-- Hero superior --}}
            <div class="rounded-3xl p-6 sm:p-8 shadow-sm border relative overflow-hidden" style="background-color: #284B39; border-color: #1F3B2D;">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                    <div class="space-y-3">
                        <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full border"
                              style="background-color: rgba(246, 235, 203, 0.12); border-color: rgba(238, 220, 166, 0.35); color: #FCF8EC;">
                            DESPANIC S.A. · {{ $rolActual }}
                        </span>
                        <h1 class="font-bold text-3xl sm:text-4xl tracking-tight text-white">
                            Bienvenido, {{ auth()->user()->name }}<span style="color: #C59B27;">.</span>
                        </h1>
                        <p class="text-sm sm:text-base max-w-2xl leading-relaxed" style="color: #EEDCA6;">
                            @if ($esAdmin)
                                Supervisa el flujo operativo completo de las 5 áreas de producción tabacalera desde un solo panel.
                            @else
                                Panel operativo personalizado para tu área asignada: {{ implode(', ', $allowedAreas) }}.
                            @endif
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs font-semibold self-start"
                         style="background-color: rgba(246, 235, 203, 0.10); border-color: rgba(238, 220, 166, 0.35); color: #FCF8EC;">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>{{ now()->format('d/m/Y') }} · En línea</span>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" style="border-color: rgba(238, 220, 166, 0.22);">
                    <div class="flex items-center gap-2 text-xs sm:text-sm" style="color: #FCF8EC;">
                        <svg class="w-4 h-4 shrink-0" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>Acceso autorizado a {{ count($allowedAreas) }} {{ count($allowedAreas) === 1 ? 'área' : 'áreas' }} de trazabilidad</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button"
                                onclick="abrirModalReportes()"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-semibold transition hover:bg-white/10"
                                style="border-color: #EEDCA6; color: #FCF8EC;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Reportes PDF / Excel
                        </button>

                        <button type="button"
                                onclick="abrirModalRegistro()"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #EEDCA6; color: #284B39;">
                            <span>+ Nuevo registro</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- KPIs dinámicos según rol --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FCF8EC; border-color: #DEC994;">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">Áreas habilitadas</p>
                        <p class="text-3xl font-bold mt-2" style="color: #284B39;">
                            {{ count($allowedAreas) }} <span class="text-sm font-normal" style="color: #8A7430;">/ 5</span>
                        </p>
                        <p class="text-xs mt-1.5" style="color: #3B5E4B;">Según tu rol activo</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #EEDCA6; color: #284B39;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-7 4 14 3-7h4"/></svg>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FCF8EC; border-color: #DEC994;">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">Movimientos recientes</p>
                        <p class="text-3xl font-bold mt-2" style="color: #284B39;">
                            {{ $movimientos->count() }} <span class="text-sm font-normal" style="color: #8A7430;">reg.</span>
                        </p>
                        <p class="text-xs mt-1.5" style="color: #3B5E4B;">Trazabilidad activa</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #EEDCA6; color: #284B39;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FCF8EC; border-color: #DEC994;">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">Volumen acumulado</p>
                        <p class="text-3xl font-bold mt-2" style="color: #284B39;">
                            {{ number_format($totalLibrasPlanta, 0, '.', ',') }} <span class="text-sm font-normal" style="color: #8A7430;">lbs</span>
                        </p>
                        <p class="text-xs mt-1.5" style="color: #3B5E4B;">En tus áreas activas</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #EEDCA6; color: #284B39;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/></svg>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FCF8EC; border-color: #DEC994;">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                            {{ isset($areasData['Pacas']) ? 'Pacas empacadas' : 'Registros en área' }}
                        </p>
                        <p class="text-3xl font-bold mt-2" style="color: #284B39;">
                            @if (isset($areasData['Pacas']))
                                {{ $pacasTotal }} <span class="text-sm font-normal" style="color: #8A7430;">pacas</span>
                            @else
                                {{ collect($areasData)->sum('registros') }} <span class="text-sm font-normal" style="color: #8A7430;">totales</span>
                            @endif
                        </p>
                        <p class="text-xs mt-1.5" style="color: #3B5E4B;">
                            {{ isset($areasData['Pacas']) ? 'Inventario listo' : 'Base de datos en vivo' }}
                        </p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #EEDCA6; color: #284B39;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                    </div>
                </div>
            </div>

            {{-- Sección de gráficos --}}
            <div class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #284B39;">Análisis operativo en tiempo real</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3B5E4B;">Filtra por período o por área para inspeccionar el ritmo de producción.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @if (count($allowedAreas) > 1)
                            <select id="filtroAreaSelect"
                                    onchange="cambiarArea(this.value)"
                                    class="px-4 py-2 rounded-xl border text-sm font-semibold focus:outline-none"
                                    style="background-color: #FCF8EC; border-color: #284B39; color: #284B39;">
                                <option value="Todas">Todas mis áreas</option>
                                @foreach ($allowedAreas as $areaNombre)
                                    <option value="{{ $areaNombre }}">{{ $areaNombre }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="hidden" id="filtroAreaSelect" value="{{ $allowedAreas[0] ?? 'Todas' }}">
                        @endif

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btn7Dias" onclick="cambiarDias(7)"
                                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background-color: #284B39; color: #FCF8EC;">
                                7 días
                            </button>
                            <button type="button" id="btn30Dias" onclick="cambiarDias(30)"
                                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #284B39;">
                                30 días
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Pulso de operación --}}
                    <div class="lg:col-span-2 rounded-3xl p-6 border shadow-sm space-y-4" style="background-color: #FCF8EC; border-color: #DEC994;">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-base font-bold" style="color: #284B39;">Pulso diario de movimientos</h3>
                                <p id="subtituloPulso" class="text-xs mt-0.5" style="color: #3B5E4B;">Periodo más reciente</p>
                            </div>
                            <span id="badgePulsoRegistros" class="text-xs font-bold px-3 py-1 rounded-full" style="background-color: #EEDCA6; color: #284B39;">
                                0 registros
                            </span>
                        </div>

                        <div class="flex items-center gap-5 text-xs font-semibold" style="color: #284B39;">
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #284B39;"></span>Entrada</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #C59B27;"></span>Salida</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #4F775C;"></span>Control</span>
                        </div>

                        <div class="h-64">
                            <canvas id="chartPulsoOperacion"></canvas>
                        </div>
                    </div>

                    {{-- Distribución por tipo --}}
                    <div class="rounded-3xl p-6 border shadow-sm flex flex-col justify-between space-y-4" style="background-color: #FCF8EC; border-color: #DEC994;">
                        <div>
                            <h3 class="text-base font-bold" style="color: #284B39;">Distribución por tipo</h3>
                            <p class="text-xs mt-0.5" style="color: #3B5E4B;">Proporción en el rango visible</p>
                        </div>

                        <div class="relative h-48 flex items-center justify-center">
                            <canvas id="chartDistribucionAnillo"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span id="anilloTotal" class="text-3xl font-bold" style="color: #284B39;">0</span>
                                <span class="text-xs" style="color: #8A7430;">registros</span>
                            </div>
                        </div>

                        <div class="pt-3 border-t space-y-2 text-xs" style="border-color: #DEC994;">
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-2 font-semibold" style="color: #284B39;"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #284B39;"></span>Entrada</span>
                                <span class="font-bold"><span id="cantEntrada">0</span> (<span id="pctEntrada">0%</span>)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-2 font-semibold" style="color: #284B39;"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #C59B27;"></span>Salida</span>
                                <span class="font-bold"><span id="cantSalida">0</span> (<span id="pctSalida">0%</span>)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-2 font-semibold" style="color: #284B39;"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #4F775C;"></span>Control</span>
                                <span class="font-bold"><span id="cantControl">0</span> (<span id="pctControl">0%</span>)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tarjetas de áreas habilitadas con acceso directo + descarga PDF/Excel --}}
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #284B39;">Tus áreas de operación</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3B5E4B;">Accede a cada módulo o genera su reporte oficial al instante.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($areasData as $nombreArea => $info)
                        <div class="rounded-3xl p-6 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                             style="background-color: #FCF8EC; border-color: #DEC994;">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #C59B27;">{{ $info['codigo'] }}</span>
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full" style="background-color: #E1EAE3; color: #284B39;">
                                        {{ $info['registros'] }} reg.
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold" style="color: #284B39;">{{ $info['titulo'] }}</h3>
                                <p class="text-xs mt-1 leading-relaxed" style="color: #3B5E4B;">{{ $info['descripcion'] }}</p>

                                <p class="text-2xl font-extrabold mt-4" style="color: #181A18;">
                                    {{ number_format($info['actual'], 0, '.', ',') }}
                                    <span class="text-xs font-semibold" style="color: #8A7430;">{{ $info['unidad'] }}</span>
                                </p>
                                <p class="text-[11px] mt-0.5" style="color: #8A7430;">{{ $info['subtitulo'] }}</p>
                            </div>

                            <div class="pt-4 mt-5 border-t space-y-2.5" style="border-color: #DEC994;">
                                <a href="{{ $info['menu_route'] }}"
                                   class="inline-flex items-center justify-center w-full px-4 py-2.5 rounded-xl text-xs font-bold transition hover:opacity-95 shadow-sm"
                                   style="background-color: #284B39; color: #FCF8EC;">
                                    Abrir área →
                                </a>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ $info['pdf_route'] }}"
                                       class="inline-flex items-center justify-center px-3 py-2 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #991B1B;">
                                        PDF
                                    </a>
                                    <a href="{{ $info['excel_route'] }}"
                                       class="inline-flex items-center justify-center px-3 py-2 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #284B39;">
                                        Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Actividad reciente --}}
            <div class="rounded-3xl border shadow-sm overflow-hidden" style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="px-6 py-4 flex items-center justify-between" style="background-color: #284B39; color: #FCF8EC;">
                    <h3 class="text-sm font-bold uppercase tracking-wider">Actividad reciente en planta</h3>
                    <span class="text-xs" style="color: #EEDCA6;">Últimos 8 movimientos</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="text-xs uppercase border-b" style="background-color: #EEDCA6; border-color: #DEC994; color: #284B39;">
                                <th class="py-3 px-5">Código</th>
                                <th class="py-3 px-5">Área</th>
                                <th class="py-3 px-5">Actividad</th>
                                <th class="py-3 px-5">Tipo</th>
                                <th class="py-3 px-5">Valor</th>
                                <th class="py-3 px-5">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: #DEC994;">
                            @forelse ($movimientos->take(8) as $mov)
                                <tr class="hover:bg-[#F3E3B6]/60 transition">
                                    <td class="py-3.5 px-5 font-bold" style="color: #284B39;">{{ $mov['lote'] }}</td>
                                    <td class="py-3.5 px-5 font-semibold">{{ $mov['area'] }}</td>
                                    <td class="py-3.5 px-5" style="color: #3B5E4B;">{{ $mov['actividad'] }}</td>
                                    <td class="py-3.5 px-5">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                              style="background-color: #E1EAE3; color: #284B39;">
                                            {{ $mov['tipo'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 font-semibold">{{ $mov['cantidad'] }}</td>
                                    <td class="py-3.5 px-5 text-xs" style="color: #6B5B28;">{{ $mov['fecha'] }} {{ $mov['hora'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm" style="color: #3B5E4B;">
                                        No hay movimientos registrados todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Modal: Nuevo registro (solo áreas permitidas) --}}
    <div id="modalNuevoRegistro" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 backdrop-blur-xs" style="background-color: rgba(40, 75, 57, 0.45);">
        <div class="w-full max-w-md rounded-3xl p-6 border shadow-xl space-y-4" style="background-color: #FCF8EC; border-color: #C59B27;">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold" style="color: #284B39;">Nuevo registro en planta</h3>
                <button type="button" onclick="cerrarModalRegistro()" class="text-sm font-bold px-2 py-1 rounded-lg" style="color: #3B5E4B;">✕</button>
            </div>
            <p class="text-xs" style="color: #3B5E4B;">Selecciona el área donde deseas registrar un movimiento:</p>
            <div class="space-y-2">
                @foreach ($areasData as $nombreArea => $info)
                    <a href="{{ $info['create_route'] }}"
                       class="block w-full px-4 py-3 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                       style="background-color: #FFFFFF; border-color: #DEC994; color: #284B39;">
                        {{ $info['codigo'] }} · {{ $info['titulo'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Modal: Centro de Reportes PDF / Excel con filtro de fechas --}}
    <div id="modalReportes" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 backdrop-blur-xs" style="background-color: rgba(40, 75, 57, 0.45);">
        <div class="w-full max-w-lg rounded-3xl p-6 border shadow-xl space-y-5" style="background-color: #FCF8EC; border-color: #C59B27;">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold" style="color: #284B39;">Generar reportes oficiales</h3>
                    <p class="text-xs" style="color: #3B5E4B;">Opcional: define un rango de fechas antes de descargar.</p>
                </div>
                <button type="button" onclick="cerrarModalReportes()" class="text-sm font-bold px-2 py-1 rounded-lg" style="color: #3B5E4B;">✕</button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="repDesde" class="block text-[11px] font-bold uppercase mb-1" style="color: #284B39;">Desde</label>
                    <input type="date" id="repDesde" class="w-full px-3 py-2 text-xs rounded-xl border" style="background-color: #FFFFFF; border-color: #DEC994;">
                </div>
                <div>
                    <label for="repHasta" class="block text-[11px] font-bold uppercase mb-1" style="color: #284B39;">Hasta</label>
                    <input type="date" id="repHasta" class="w-full px-3 py-2 text-xs rounded-xl border" style="background-color: #FFFFFF; border-color: #DEC994;">
                </div>
            </div>

            <div class="space-y-2.5">
                @foreach ($areasData as $nombreArea => $info)
                    <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl border" style="background-color: #FFFFFF; border-color: #DEC994;">
                        <div>
                            <p class="text-xs font-bold" style="color: #284B39;">{{ $info['codigo'] }} · {{ $nombreArea }}</p>
                            <p class="text-[11px]" style="color: #8A7430;">{{ $info['registros'] }} registros disponibles</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    onclick="descargarReporte('{{ $info['pdf_route'] }}')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold text-white transition hover:opacity-90"
                                    style="background-color: #991B1B;">
                                PDF
                            </button>
                            <button type="button"
                                    onclick="descargarReporte('{{ $info['excel_route'] }}')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition hover:opacity-90"
                                    style="background-color: #284B39; color: #FCF8EC;">
                                Excel
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const registrosReales = @json($movimientos);
        let areaSeleccionada = document.getElementById('filtroAreaSelect')?.value || 'Todas';
        let diasSeleccionados = 7;
        let chartPulso = null;
        let chartAnillo = null;

        function formatearFechaCorta(fechaISO) {
            const partes = fechaISO.split('-');
            return `${partes[2]}/${partes[1]}`;
        }

        function obtenerFechaBase(lista) {
            if (!lista || lista.length === 0) return new Date();
            const fechasOrdenadas = lista.map(r => r.fecha).sort();
            const ultima = fechasOrdenadas[fechasOrdenadas.length - 1];
            const [y, m, d] = ultima.split('-').map(Number);
            return new Date(y, m - 1, d);
        }

        function obtenerFechasRango(dias, fechaBase) {
            const fechas = [];
            for (let i = dias - 1; i >= 0; i--) {
                const d = new Date(fechaBase);
                d.setDate(fechaBase.getDate() - i);
                fechas.push(`${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`);
            }
            return fechas;
        }

        function actualizarGraficos() {
            const porArea = registrosReales.filter(r => areaSeleccionada === 'Todas' || r.area === areaSeleccionada);
            const fechaBase = obtenerFechaBase(porArea.length > 0 ? porArea : registrosReales);
            const fechas = obtenerFechasRango(diasSeleccionados, fechaBase);
            const fechaInicio = fechas[0];
            const fechaFin = fechas[fechas.length - 1];

            const filtrados = porArea.filter(r => r.fecha >= fechaInicio && r.fecha <= fechaFin);

            document.getElementById('badgePulsoRegistros').textContent = `${filtrados.length} registros`;
            document.getElementById('subtituloPulso').textContent = `${areaSeleccionada === 'Todas' ? 'Todas las áreas' : areaSeleccionada} · ${formatearFechaCorta(fechaInicio)} – ${formatearFechaCorta(fechaFin)}`;

            const entradasPorDia = fechas.map(f => filtrados.filter(r => r.fecha === f && r.tipo === 'Entrada').length);
            const salidasPorDia  = fechas.map(f => filtrados.filter(r => r.fecha === f && r.tipo === 'Salida').length);
            const controlPorDia  = fechas.map(f => filtrados.filter(r => r.fecha === f && r.tipo === 'Control').length);

            const canvasPulso = document.getElementById('chartPulsoOperacion');
            if (canvasPulso && typeof Chart !== 'undefined') {
                if (chartPulso) chartPulso.destroy();
                chartPulso = new Chart(canvasPulso, {
                    type: 'bar',
                    data: {
                        labels: fechas.map(formatearFechaCorta),
                        datasets: [
                            { label: 'Entrada', data: entradasPorDia, backgroundColor: '#284B39', borderRadius: 4 },
                            { label: 'Salida',  data: salidasPorDia,  backgroundColor: '#C59B27', borderRadius: 4 },
                            { label: 'Control', data: controlPorDia,  backgroundColor: '#4F775C', borderRadius: 4 }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#3B5E4B', font: { size: 11 } } },
                            y: { beginAtZero: true, grid: { color: '#EEDCA6' }, ticks: { stepSize: 1, precision: 0, color: '#8A7430', font: { size: 11 } } }
                        }
                    }
                });
            }

            const totalEntrada = filtrados.filter(r => r.tipo === 'Entrada').length;
            const totalSalida  = filtrados.filter(r => r.tipo === 'Salida').length;
            const totalControl = filtrados.filter(r => r.tipo === 'Control').length;
            const total = filtrados.length;

            document.getElementById('anilloTotal').textContent = total;
            document.getElementById('cantEntrada').textContent = totalEntrada;
            document.getElementById('cantSalida').textContent  = totalSalida;
            document.getElementById('cantControl').textContent = totalControl;

            document.getElementById('pctEntrada').textContent = total > 0 ? Math.round((totalEntrada / total) * 100) + '%' : '0%';
            document.getElementById('pctSalida').textContent  = total > 0 ? Math.round((totalSalida / total) * 100) + '%' : '0%';
            document.getElementById('pctControl').textContent = total > 0 ? Math.round((totalControl / total) * 100) + '%' : '0%';

            const canvasAnillo = document.getElementById('chartDistribucionAnillo');
            if (canvasAnillo && typeof Chart !== 'undefined') {
                if (chartAnillo) chartAnillo.destroy();
                chartAnillo = new Chart(canvasAnillo, {
                    type: 'doughnut',
                    data: {
                        labels: ['Entrada', 'Salida', 'Control'],
                        datasets: [{
                            data: total > 0 ? [totalEntrada, totalSalida, totalControl] : [1, 0, 0],
                            backgroundColor: total > 0 ? ['#284B39', '#C59B27', '#4F775C'] : ['#EEDCA6', '#EEDCA6', '#EEDCA6'],
                            borderWidth: 2,
                            borderColor: '#FCF8EC',
                            cutout: '72%'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { enabled: total > 0 } }
                    }
                });
            }
        }

        function cambiarArea(area) {
            areaSeleccionada = area;
            actualizarGraficos();
        }

        function cambiarDias(dias) {
            diasSeleccionados = dias;
            const btn7 = document.getElementById('btn7Dias');
            const btn30 = document.getElementById('btn30Dias');
            if (dias === 7) {
                btn7.style.backgroundColor = '#284B39'; btn7.style.color = '#FCF8EC';
                btn30.style.backgroundColor = 'transparent'; btn30.style.color = '#284B39';
            } else {
                btn30.style.backgroundColor = '#284B39'; btn30.style.color = '#FCF8EC';
                btn7.style.backgroundColor = 'transparent'; btn7.style.color = '#284B39';
            }
            actualizarGraficos();
        }

        function abrirModalRegistro() { document.getElementById('modalNuevoRegistro').classList.remove('hidden'); }
        function cerrarModalRegistro() { document.getElementById('modalNuevoRegistro').classList.add('hidden'); }
        function abrirModalReportes() { document.getElementById('modalReportes').classList.remove('hidden'); }
        function cerrarModalReportes() { document.getElementById('modalReportes').classList.add('hidden'); }

        function descargarReporte(baseUrl) {
            const desde = document.getElementById('repDesde')?.value || '';
            const hasta = document.getElementById('repHasta')?.value || '';
            const params = new URLSearchParams();
            if (desde) params.append('desde', desde);
            if (hasta) params.append('hasta', hasta);
            const url = params.toString() ? `${baseUrl}?${params.toString()}` : baseUrl;
            window.location.href = url;
        }

        document.addEventListener('DOMContentLoaded', actualizarGraficos);
    </script>
</x-app-layout>
