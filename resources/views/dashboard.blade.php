<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #F6EBCB;">
        <div class="max-w-7xl mx-auto space-y-8">

            <div class="rounded-3xl p-6 sm:p-8 shadow-sm border relative overflow-hidden" style="background-color: #2d5743; border-color: #234434;">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                    <div class="space-y-3">
                        <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full border"
                              style="background-color: rgba(246, 235, 203, 0.12); border-color: rgba(238, 220, 166, 0.35); color: #F6EBCB;">
                            DESPANIC S.A. · Trazabilidad Tabacalera
                        </span>
                        <h1 class="font-bold text-3xl sm:text-4xl tracking-tight text-white">
                            Bienvenido, {{ auth()->user()->name ?? 'Admin General' }}<span style="color: #EEDCA6;">.</span>
                        </h1>
                        <p class="text-sm sm:text-base max-w-2xl leading-relaxed" style="color: #EEDCA6;">
                            Supervisa el flujo operativo de las 5 áreas de producción tabacalera desde un solo lugar, de forma centralizada y segura.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs font-semibold self-start"
                         style="background-color: rgba(246, 235, 203, 0.10); border-color: rgba(238, 220, 166, 0.35); color: #F6EBCB;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"></path>
                        </svg>
                        Turno de producción
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" style="border-color: rgba(238, 220, 166, 0.22);">
                    <div class="flex items-center gap-2 text-xs sm:text-sm" style="color: #F6EBCB;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <span>Trazabilidad en cada etapa del proceso</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button"
                                onclick="exportarCSV()"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-semibold transition hover:bg-white/10"
                                style="border-color: #EEDCA6; color: #F6EBCB;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"></path>
                            </svg>
                            Exportar
                        </button>

                        <button type="button"
                                onclick="abrirModalRegistro()"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #EEDCA6; color: #2d5743;">
                            <span>+ Nuevo registro</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    <div>
                        <p class="text-sm font-medium" style="color: #3A5A40;">Áreas operativas</p>
                        <p class="text-3xl font-bold mt-2" style="color: #2d5743;">5 <span class="text-sm font-normal" style="color: #8A7430;">/ 5</span></p>
                        <p class="text-xs mt-2" style="color: #8A7430;">Flujo continuo sin tope fijo</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #2d5743;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-7 4 14 3-7h4"></path>
                        </svg>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    <div>
                        <p class="text-sm font-medium" style="color: #3A5A40;">Registros de planta</p>
                        <p class="text-3xl font-bold mt-2" style="color: #2d5743;"><span id="kpiTotalRegistros">{{ $movimientos->count() }}</span> <span class="text-sm font-normal" style="color: #8A7430;">registros</span></p>
                        <p class="text-xs mt-2" style="color: #8A7430;">Trazabilidad de la operación</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #2d5743;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                        </svg>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    <div>
                        <p class="text-sm font-medium" style="color: #3A5A40;">Cantidad acumulada</p>
                        <p class="text-3xl font-bold mt-2" style="color: #2d5743;">{{ number_format($totalLibrasPlanta, 0, '.', ',') }} <span class="text-sm font-normal" style="color: #8A7430;">lbs</span></p>
                        <p class="text-xs mt-2" style="color: #8A7430;">Total almacenado y procesado</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #2d5743;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"></path>
                        </svg>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm flex items-start justify-between" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    <div>
                        <p class="text-sm font-medium" style="color: #3A5A40;">Pacas almacenadas</p>
                        <p class="text-3xl font-bold mt-2" style="color: #2d5743;">{{ $pacasTotal }} <span class="text-sm font-normal" style="color: #8A7430;">pacas</span></p>
                        <p class="text-xs mt-2" style="color: #8A7430;">Inventario de empaque</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #2d5743;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="7" width="18" height="13" rx="2"></rect>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="space-y-5 pt-2">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #2d5743;">La planta, en números</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">Cantidades y movimientos reales almacenados en el sistema.</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <select id="filtroAreaSelect"
                                onchange="cambiarArea(this.value)"
                                class="px-4 py-2 rounded-xl border text-sm font-medium focus:outline-none"
                                style="background-color: #FFFDF7; border-color: #2d5743; color: #2d5743;">
                            <option value="Todas">Todas las áreas</option>
                            <option value="Recepción">Recepción</option>
                            <option value="Pilones">Pilones</option>
                            <option value="Despalillo">Despalillo</option>
                            <option value="Secadero">Secadero</option>
                            <option value="Pacas">Pacas</option>
                        </select>

                        <div class="inline-flex p-1 rounded-xl border" style="background-color: #EEDCA6; border-color: #C59B27;">
                            <button type="button" id="btn7Dias" onclick="cambiarDias(7)"
                                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition shadow-sm"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                7 días
                            </button>
                            <button type="button" id="btn30Dias" onclick="cambiarDias(30)"
                                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="color: #2d5743;">
                                30 días
                            </button>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm space-y-5" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-base font-bold" style="color: #2d5743;">Pulso de la operación</h3>
                            <p id="subtituloPulso" class="text-xs mt-0.5" style="color: #3A5A40;">Periodo hasta el último registro</p>
                        </div>
                        <span id="badgePulsoRegistros" class="text-xs font-semibold px-3 py-1 rounded-lg" style="background-color: #F6EBCB; color: #2d5743;">
                            0 registros
                        </span>
                    </div>

                    <div class="flex items-center gap-5 text-xs font-medium" style="color: #2d5743;">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #2d5743;"></span>Entrada</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #C59B27;"></span>Salida</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background-color: #3A5A40;"></span>Control</span>
                    </div>

                    <div class="h-56">
                        <canvas id="chartPulsoOperacion"></canvas>
                    </div>

                    <p class="pt-3 border-t text-xs" style="border-color: #EEDCA6; color: #8A7430;">
                        Pasa por las barras para consultar el detalle diario.
                    </p>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm space-y-5" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    <div>
                        <h3 class="text-base font-bold" style="color: #2d5743;">Distribución de movimientos</h3>
                        <p class="text-xs mt-0.5" style="color: #3A5A40;">Por tipo de registro en el periodo</p>
                    </div>

                    <div class="relative h-52 flex items-center justify-center">
                        <canvas id="chartDistribucionAnillo"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span id="anilloTotal" class="text-3xl font-bold" style="color: #2d5743;">0</span>
                            <span class="text-xs" style="color: #8A7430;">registros totales</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t space-y-2.5 text-xs" style="border-color: #EEDCA6;">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2 font-medium" style="color: #2d5743;">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: #2d5743;"></span>
                                Entrada
                            </span>
                            <div class="flex items-center gap-4">
                                <span id="cantEntrada" class="font-bold" style="color: #2d5743;">0</span>
                                <span id="pctEntrada" class="w-10 text-right" style="color: #8A7430;">0%</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2 font-medium" style="color: #2d5743;">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: #C59B27;"></span>
                                Salida
                            </span>
                            <div class="flex items-center gap-4">
                                <span id="cantSalida" class="font-bold" style="color: #2d5743;">0</span>
                                <span id="pctSalida" class="w-10 text-right" style="color: #8A7430;">0%</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-2 font-medium" style="color: #2d5743;">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: #3A5A40;"></span>
                                Control
                            </span>
                            <div class="flex items-center gap-4">
                                <span id="cantControl" class="font-bold" style="color: #2d5743;">0</span>
                                <span id="pctControl" class="w-10 text-right" style="color: #8A7430;">0%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl p-6 border shadow-sm space-y-4" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="text-base font-bold" style="color: #2d5743;">Cantidad almacenada por área</h3>
                            <p class="text-xs mt-0.5" style="color: #3A5A40;">Acumulado real registrado en cada área · Selecciona un área para filtrar los gráficos</p>
                        </div>
                        <span class="text-xs font-medium px-3 py-1 rounded-full self-start" style="background-color: #F6EBCB; color: #2d5743;">
                            Sin límite fijo
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        @foreach ($areasData as $nombreArea => $datosArea)
                            <button type="button"
                                    onclick="seleccionarTarjetaArea('{{ $nombreArea }}')"
                                    id="card-cap-{{ $nombreArea }}"
                                    class="tarjeta-capacidad text-left rounded-xl p-4 border transition hover:shadow-sm"
                                    style="background-color: #F6EBCB; border-color: #E5D7B5;">
                                <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                                    <span style="color: #2d5743;">{{ $nombreArea }}</span>
                                    <span style="color: #C59B27;">{{ $datosArea['registros'] }} reg.</span>
                                </div>
                                <p class="text-base font-bold" style="color: #2d5743;">
                                    {{ number_format($datosArea['actual'], 0, '.', ',') }}
                                    <span class="text-xs font-normal" style="color: #3A5A40;">{{ $datosArea['unidad'] }}</span>
                                </p>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-5 pt-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold" style="color: #2d5743;">El recorrido de tu tabaco</h2>
                        <p class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">Cinco áreas conectadas. Un solo control.</p>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full border"
                          style="background-color: #FFFDF7; border-color: #C59B27; color: #2d5743;">
                        Flujo de producción
                    </span>
                </div>

                <div class="rounded-2xl px-6 py-4 border flex flex-wrap items-center justify-between gap-4" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                    @foreach (['Recepción', 'Pilones', 'Despalillo', 'Secadero', 'Pacas'] as $idx => $paso)
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full border flex items-center justify-center text-xs font-bold"
                                  style="background-color: #F6EBCB; border-color: #C59B27; color: #2d5743;">
                                {{ $idx + 1 }}
                            </span>
                            <span class="text-xs sm:text-sm font-medium" style="color: #2d5743;">{{ $paso }}</span>
                        </div>
                        @if (!$loop->last)
                            <div class="hidden md:block flex-1 h-px" style="background-color: #EEDCA6;"></div>
                        @endif
                    @endforeach
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                    <a href="{{ route('receptions.menu') }}" class="rounded-2xl p-6 border shadow-sm transition hover:shadow-md block" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #2d5743;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full border" style="background-color: #F6EBCB; border-color: #EEDCA6; color: #2d5743;">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #2d5743;"></span> Operativa
                            </span>
                        </div>
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #C59B27;">Área 01</p>
                        <h3 class="text-lg font-bold mt-0.5" style="color: #2d5743;">Recepción de Materia Prima</h3>
                        <p class="text-xs mt-1 mb-5" style="color: #3A5A40;">Gestión de lotes y proveedores que ingresan a planta.</p>
                        <p class="text-2xl font-bold" style="color: #2d5743;">{{ number_format($areasData['Recepción']['actual'], 0, '.', ',') }} <span class="text-xs font-normal" style="color: #8A7430;">lbs</span></p>
                        <p class="text-xs mt-1" style="color: #8A7430;">Tabaco recibido · {{ $areasData['Recepción']['registros'] }} registros</p>
                    </a>

                    <a href="{{ route('pilons.menu') }}" class="rounded-2xl p-6 border shadow-sm transition hover:shadow-md block" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #C59B27;">
                                <svg class="w-5 h-5 shrink-0" style="color: #C59B27;" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2.5L2.5 7.5 12 12.5l9.5-5L12 2.5zm-7.1 8.2L2.5 12l9.5 5 9.5-5-2.4-1.3L12 14.6l-7.1-3.9zm0 4.5L2.5 16.5 12 21.5l9.5-5-2.4-1.3L12 19.1l-7.1-3.9z"/>
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full border" style="background-color: #F6EBCB; border-color: #EEDCA6; color: #2d5743;">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #2d5743;"></span> Operativa
                            </span>
                        </div>
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #C59B27;">Área 02</p>
                        <h3 class="text-lg font-bold mt-0.5" style="color: #2d5743;">Pilones y Fermentación</h3>
                        <p class="text-xs mt-1 mb-5" style="color: #3A5A40;">Control térmico, eventos, giros y armado de pilones.</p>
                        <p class="text-2xl font-bold" style="color: #2d5743;">{{ number_format($areasData['Pilones']['actual'], 0, '.', ',') }} <span class="text-xs font-normal" style="color: #8A7430;">lbs</span></p>
                        <p class="text-xs mt-1" style="color: #8A7430;">En fermentación · {{ $areasData['Pilones']['registros'] }} registros</p>
                    </a>

                    <a href="{{ route('destemmings.menu') }}" class="rounded-2xl p-6 border shadow-sm transition hover:shadow-md block" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #3A5A40;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 21c8-4 14-10 14-18-8 0-14 6-14 14v4z"></path>
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full border" style="background-color: #F6EBCB; border-color: #EEDCA6; color: #2d5743;">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #2d5743;"></span> Operativa
                            </span>
                        </div>
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #C59B27;">Área 03</p>
                        <h3 class="text-lg font-bold mt-0.5" style="color: #2d5743;">Despalillo</h3>
                        <p class="text-xs mt-1 mb-5" style="color: #3A5A40;">Control de operarios, entregas y clases de tabaco.</p>
                        <p class="text-2xl font-bold" style="color: #2d5743;">{{ number_format($areasData['Despalillo']['actual'], 0, '.', ',') }} <span class="text-xs font-normal" style="color: #8A7430;">lbs</span></p>
                        <p class="text-xs mt-1" style="color: #8A7430;">Tabaco procesado · {{ $areasData['Despalillo']['registros'] }} registros</p>
                    </a>

                    <a href="{{ route('dryings.menu') }}" class="rounded-2xl p-6 border shadow-sm transition hover:shadow-md block" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #C59B27;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V4m4 3V4m4 3V4M5 11h14v7a2 2 0 01-2 2H7a2 2 0 01-2-2v-7z"></path>
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full border" style="background-color: #F6EBCB; border-color: #EEDCA6; color: #2d5743;">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #2d5743;"></span> Operativa
                            </span>
                        </div>
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #C59B27;">Área 04</p>
                        <h3 class="text-lg font-bold mt-0.5" style="color: #2d5743;">Secadero y Hornos</h3>
                        <p class="text-xs mt-1 mb-5" style="color: #3A5A40;">Monitoreo de ingresos a hornos y gavetas de secado.</p>
                        <p class="text-2xl font-bold" style="color: #2d5743;">{{ number_format($areasData['Secadero']['actual'], 0, '.', ',') }} <span class="text-xs font-normal" style="color: #8A7430;">lbs</span></p>
                        <p class="text-xs mt-1" style="color: #8A7430;">En proceso de secado · {{ $areasData['Secadero']['registros'] }} registros</p>
                    </a>

                    <a href="{{ route('bales.menu') }}" class="rounded-2xl p-6 border shadow-sm transition hover:shadow-md block" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #F6EBCB; color: #2d5743;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="3" y="7" width="18" height="13" rx="2"></rect>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full border" style="background-color: #F6EBCB; border-color: #EEDCA6; color: #2d5743;">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #2d5743;"></span> Operativa
                            </span>
                        </div>
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #C59B27;">Área 05</p>
                        <h3 class="text-lg font-bold mt-0.5" style="color: #2d5743;">Empaque y Pacas</h3>
                        <p class="text-xs mt-1 mb-5" style="color: #3A5A40;">Registro final de empaque para exportación.</p>
                        <p class="text-2xl font-bold" style="color: #2d5743;">{{ $pacasTotal }} <span class="text-xs font-normal" style="color: #8A7430;">pacas</span></p>
                        <p class="text-xs mt-1" style="color: #8A7430;">Listas para exportación</p>
                    </a>

                    <div class="rounded-2xl p-6 border shadow-sm flex flex-col justify-between" style="background-color: #FFFDF7; border-color: #E5D7B5;">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="text-sm font-bold flex items-center gap-2" style="color: #2d5743;">
                                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: #C59B27;"></span>
                                    Actividad Reciente en Planta
                                </span>
                            </div>

                            <div class="space-y-4">
                                @forelse ($movimientos->take(3) as $mov)
                                    <div class="flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-full border flex items-center justify-center shrink-0 mt-0.5"
                                             style="background-color: #F6EBCB; border-color: #EEDCA6; color: #2d5743;">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div class="text-xs">
                                            <p class="font-bold" style="color: #2d5743;">
                                                {{ $mov['usuario'] }} <span class="font-normal" style="color: #8A7430;">· {{ $mov['area'] }}</span>
                                            </p>
                                            <p class="mt-0.5" style="color: #3A5A40;">{{ $mov['actividad'] }}</p>
                                            <p class="text-[11px] mt-0.5" style="color: #8A7430;">{{ $mov['fecha'] }} {{ $mov['hora'] }} · {{ $mov['lote'] }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs" style="color: #8A7430;">Sin movimientos registrados en este turno.</p>
                                @endforelse
                            </div>
                        </div>

                        <a href="{{ route('receptions.menu') }}"
                           class="mt-6 pt-4 border-t inline-flex items-center justify-center gap-1.5 text-xs font-semibold hover:underline"
                           style="border-color: #EEDCA6; color: #2d5743;">
                            <span>Ver toda la actividad</span>
                            <span>→</span>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div id="modalNuevoRegistro" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background-color: rgba(45, 87, 67, 0.55);">
        <div class="w-full max-w-md rounded-2xl p-6 border shadow-xl space-y-4" style="background-color: #FFFDF7; border-color: #C59B27;">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold" style="color: #2d5743;">Nuevo registro en planta</h3>
                <button type="button" onclick="cerrarModalRegistro()" class="text-sm font-bold px-2 py-1 rounded-lg" style="color: #3A5A40;">✕</button>
            </div>
            <p class="text-xs" style="color: #3A5A40;">Selecciona el área donde deseas registrar un movimiento:</p>
            <div class="space-y-2">
                <a href="{{ route('lots_receptions.create') }}" class="block w-full px-4 py-3 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]" style="background-color: #F6EBCB; border-color: #E5D7B5; color: #2d5743;">1. Recepción de Materia Prima</a>
                <a href="{{ route('pilons.create') }}" class="block w-full px-4 py-3 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]" style="background-color: #F6EBCB; border-color: #E5D7B5; color: #2d5743;">2. Pilones y Fermentación</a>
                <a href="{{ route('destemming_preparations.create') }}" class="block w-full px-4 py-3 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]" style="background-color: #F6EBCB; border-color: #E5D7B5; color: #2d5743;">3. Despalillo</a>
                <a href="{{ route('drying_receptions.create') }}" class="block w-full px-4 py-3 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]" style="background-color: #F6EBCB; border-color: #E5D7B5; color: #2d5743;">4. Secadero y Hornos</a>
                <a href="{{ route('bale_packagings.create') }}" class="block w-full px-4 py-3 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]" style="background-color: #F6EBCB; border-color: #E5D7B5; color: #2d5743;">5. Empaque y Pacas</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const registrosReales = @json($movimientos);
        let areaSeleccionada = 'Todas';
        let diasSeleccionados = 7;
        let chartPulso = null;
        let chartAnillo = null;

        function formatearFechaCorta(fechaISO) {
            const partes = fechaISO.split('-');
            return `${partes[2]}/${partes[1]}`;
        }

        function obtenerFechaBase(lista) {
            if (!lista || lista.length === 0) {
                return new Date();
            }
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
                const yyyy = d.getFullYear();
                const mm = String(d.getMonth() + 1).padStart(2, '0');
                const dd = String(d.getDate()).padStart(2, '0');
                fechas.push(`${yyyy}-${mm}-${dd}`);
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
            document.getElementById('subtituloPulso').textContent = `Periodo hasta el último registro · ${formatearFechaCorta(fechaInicio)} – ${formatearFechaCorta(fechaFin)}`;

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
                            { label: 'Entrada', data: entradasPorDia, backgroundColor: '#2d5743', borderRadius: 4, barThickness: diasSeleccionados === 7 ? 16 : 8 },
                            { label: 'Salida',  data: salidasPorDia,  backgroundColor: '#C59B27', borderRadius: 4, barThickness: diasSeleccionados === 7 ? 16 : 8 },
                            { label: 'Control', data: controlPorDia,  backgroundColor: '#3A5A40', borderRadius: 4, barThickness: diasSeleccionados === 7 ? 16 : 8 }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, border: { display: false }, ticks: { color: '#3A5A40', font: { size: 11 } } },
                            y: { beginAtZero: true, border: { display: false }, grid: { color: '#F6EBCB' }, ticks: { stepSize: 1, precision: 0, color: '#8A7430', font: { size: 11 } } }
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
                            backgroundColor: total > 0 ? ['#2d5743', '#C59B27', '#3A5A40'] : ['#EEDCA6', '#EEDCA6', '#EEDCA6'],
                            borderWidth: 2,
                            borderColor: '#FFFDF7',
                            cutout: '76%'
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
            document.getElementById('filtroAreaSelect').value = area;
            document.querySelectorAll('.tarjeta-capacidad').forEach(el => {
                el.style.borderColor = '#E5D7B5';
                el.style.backgroundColor = '#F6EBCB';
            });
            const activa = document.getElementById('card-cap-' + area);
            if (activa) {
                activa.style.borderColor = '#2d5743';
                activa.style.backgroundColor = '#EEDCA6';
            }
            actualizarGraficos();
        }

        function seleccionarTarjetaArea(area) {
            cambiarArea(areaSeleccionada === area ? 'Todas' : area);
        }

        function cambiarDias(dias) {
            diasSeleccionados = dias;
            const btn7 = document.getElementById('btn7Dias');
            const btn30 = document.getElementById('btn30Dias');
            if (dias === 7) {
                btn7.style.backgroundColor = '#2d5743';
                btn7.style.color = '#F6EBCB';
                btn30.style.backgroundColor = 'transparent';
                btn30.style.color = '#2d5743';
            } else {
                btn30.style.backgroundColor = '#2d5743';
                btn30.style.color = '#F6EBCB';
                btn7.style.backgroundColor = 'transparent';
                btn7.style.color = '#2d5743';
            }
            actualizarGraficos();
        }

        function exportarCSV() {
            const encabezados = ['Lote', 'Área', 'Actividad', 'Tipo', 'Cantidad', 'Fecha'];
            const filas = registrosReales.map(r => [r.lote, r.area, r.actividad, r.tipo, r.cantidad, `${r.fecha}T${r.hora}:00`]);
            const csv = '\uFEFF' + [encabezados, ...filas].map(e => e.map(v => `"${v}"`).join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'despanic-trazabilidad.csv';
            link.click();
        }

        function abrirModalRegistro() {
            document.getElementById('modalNuevoRegistro').classList.remove('hidden');
        }

        function cerrarModalRegistro() {
            document.getElementById('modalNuevoRegistro').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', actualizarGraficos);
    </script>
</x-app-layout>
