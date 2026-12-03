<x-app-layout>
    @php
        $totalLotes = \Illuminate\Support\Facades\Schema::hasTable('lots_receptions')
            ? \Illuminate\Support\Facades\DB::table('lots_receptions')->count()
            : 0;

        $totalLibras = \Illuminate\Support\Facades\Schema::hasTable('lots_receptions')
            ? (float) \Illuminate\Support\Facades\DB::table('lots_receptions')->sum('pounds_received')
            : 0;

        $proveedoresCount = (\Illuminate\Support\Facades\Schema::hasTable('lots_receptions') && \Illuminate\Support\Facades\Schema::hasColumn('lots_receptions', 'producer'))
            ? \Illuminate\Support\Facades\DB::table('lots_receptions')->whereNotNull('producer')->distinct()->count('producer')
            : 0;

        $pendientesCount = \Illuminate\Support\Facades\Schema::hasTable('lots_details')
            ? max(0, $totalLotes - \Illuminate\Support\Facades\DB::table('lots_details')->count())
            : 0;

        $ultimosLotes = \Illuminate\Support\Facades\Schema::hasTable('lots_receptions')
            ? \Illuminate\Support\Facades\DB::table('lots_receptions')->orderByDesc('id')->limit(5)->get()
            : collect();
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-7xl mx-auto space-y-6">

            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold inline-flex items-center gap-2 hover:underline" style="color: #2d5743;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Volver al Panel Principal</span>
                </a>

                <span class="px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full border inline-flex items-center gap-2"
                      style="background-color: #F6EBCB; border-color: #C59B27; color: #2d5743;">
                    <span class="w-2 h-2 rounded-full" style="background-color: #2d5743;"></span>
                    Área 01 · Recepción
                </span>
            </div>

            <div class="rounded-3xl p-6 sm:p-8 border shadow-sm space-y-6" style="background-color: #2d5743; border-color: #234434;">
                <div class="space-y-2">
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                        Del campo a nuestra planta
                    </p>
                    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                        El origen de cada hoja<span style="color: #C59B27;">.</span>
                    </h1>
                    <p class="text-sm sm:text-base max-w-2xl leading-relaxed" style="color: #F6EBCB;">
                        Aquí comienza la trazabilidad. Administra los lotes recibidos y conoce cada detalle de la materia prima que ingresa a DESPANIC S.A.
                    </p>
                </div>

                <div class="inline-flex items-center gap-3.5 px-4 py-3 rounded-2xl border"
                     style="background-color: rgba(246, 235, 203, 0.12); border-color: rgba(238, 220, 166, 0.35);">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                         style="background-color: #EEDCA6; color: #2d5743;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white">Trazabilidad desde el origen</p>
                        <p class="text-[11px]" style="color: #EEDCA6;">Identifica · Registra · Verifica</p>
                    </div>
                </div>

                <div class="pt-6 border-t grid grid-cols-2 lg:grid-cols-4 gap-6" style="border-color: rgba(238, 220, 166, 0.25);">
                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                            </svg>
                            <span>Lotes registrados</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($totalLotes, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lotes</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span>Materia prima recibida</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ number_format($totalLibras, 0, '.', ',') }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lb</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Proveedores de origen</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($proveedoresCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">proveedores</span>
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #EEDCA6;">
                            <svg class="w-4 h-4" style="color: #C59B27;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Pendientes de revisión</span>
                        </div>
                        <p class="text-3xl font-bold mt-1.5 text-white">
                            {{ str_pad($pendientesCount, 2, '0', STR_PAD_LEFT) }}
                            <span class="text-xs font-normal" style="color: #EEDCA6;">lotes</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-bold" style="color: #2d5743;">¿Qué deseas gestionar?</h2>
                    <p class="text-xs sm:text-sm mt-0.5" style="color: #3A5A40;">Selecciona una opción para continuar con la recepción.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold" style="color: #C59B27;">01</span>
                            </div>

                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #2d5743;">Registro y control</p>
                            <h3 class="text-2xl font-bold mt-1" style="color: #2d5743;">Recepción de Lotes</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Administra los registros principales de lotes recibidos, proveedores y libras.
                            </p>

                            <div class="space-y-2.5 pt-4 border-t text-xs mb-6" style="border-color: #D4C392; color: #3A5A40;">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Ingresos de materia prima</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Proveedores y peso recibido</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('lots_receptions.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Abrir Recepción de Lotes</span>
                            <span>→</span>
                        </a>
                    </div>

                    <div class="rounded-3xl p-6 sm:p-7 border shadow-sm flex flex-col justify-between transition hover:shadow-md"
                         style="background-color: #F6EBCB; border-color: #D4C392;">
                        <div>
                            <div class="flex items-start justify-between mb-5">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                                     style="background-color: #2d5743; color: #F6EBCB;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold" style="color: #C59B27;">02</span>
                            </div>

                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #2d5743;">Información y trazabilidad</p>
                            <h3 class="text-2xl font-bold mt-1" style="color: #2d5743;">Detalles de Lotes</h3>
                            <p class="text-xs sm:text-sm mt-2 mb-5 leading-relaxed" style="color: #3A5A40;">
                                Gestiona la información detallada, especificaciones y características de los lotes.
                            </p>

                            <div class="space-y-2.5 pt-4 border-t text-xs mb-6" style="border-color: #D4C392; color: #3A5A40;">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Origen y variedad de tabaco</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 shrink-0" style="color: #2d5743;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Humedad y revisión de lotes</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('lots_details.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full px-5 py-3.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #2d5743; color: #F6EBCB;">
                            <span>Abrir Detalles de Lotes</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border shadow-sm overflow-hidden" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="p-6 flex items-center justify-between gap-4 border-b" style="border-color: #D4C392;">
                    <div>
                        <h3 class="text-lg font-bold" style="color: #2d5743;">Últimos lotes recibidos</h3>
                        <p class="text-xs mt-0.5" style="color: #3A5A40;">Un vistazo a los ingresos de materia prima.</p>
                    </div>
                    <a href="{{ route('lots_receptions.index') }}"
                       class="text-xs font-semibold inline-flex items-center gap-1.5 hover:underline"
                       style="color: #2d5743;">
                        <span>Ver todos los lotes</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs font-semibold border-b"
                                style="background-color: #EEDCA6; border-color: #D4C392; color: #2d5743;">
                                <th class="py-3.5 px-6">Lote / Variedad</th>
                                <th class="py-3.5 px-6">Proveedor</th>
                                <th class="py-3.5 px-6">Peso recibido</th>
                                <th class="py-3.5 px-6">Estado</th>
                                <th class="py-3.5 px-6">Fecha</th>
                                <th class="py-3.5 px-6"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-xs" style="border-color: #D4C392; color: #2d5743;">
                            @forelse ($ultimosLotes as $lote)
                                <tr class="transition hover:bg-[#EEDCA6]/50">
                                    <td class="py-4 px-6">
                                        <p class="font-bold text-sm" style="color: #2d5743;">
                                            {{ $lote->code ?? $lote->lot_code ?? ('LOT-' . str_pad($lote->id, 3, '0', STR_PAD_LEFT)) }}
                                        </p>
                                        <p class="text-[11px]" style="color: #8A7430;">
                                            {{ $lote->variety ?? $lote->tobacco_type ?? 'Tabaco' }}
                                        </p>
                                    </td>
                                    <td class="py-4 px-6 font-medium" style="color: #3A5A40;">
                                        {{ $lote->producer ?? $lote->supplier ?? 'Proveedor registrado' }}
                                    </td>
                                    <td class="py-4 px-6 font-bold text-sm" style="color: #2d5743;">
                                        {{ number_format((float) ($lote->pounds_received ?? 0), 0, '.', ',') }}
                                        <span class="text-xs font-normal" style="color: #8A7430;">lb</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold border"
                                              style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                            {{ $lote->status ?? 'Recibido' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6" style="color: #3A5A40;">
                                        {{ \Carbon\Carbon::parse($lote->date ?? $lote->created_at ?? now())->format('d M') }}
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('lots_receptions.index') }}" class="font-bold hover:underline" style="color: #2d5743;">→</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center text-xs" style="color: #8A7430;">
                                        Aún no hay lotes recibidos registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl p-5 border flex items-center gap-4" style="background-color: #F6EBCB; border-color: #D4C392;">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                     style="background-color: #2d5743; color: #F6EBCB;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="text-xs">
                    <p class="font-bold" style="color: #2d5743;">Un buen registro es el inicio de una buena producción.</p>
                    <p class="mt-0.5" style="color: #3A5A40;">
                        Registra primero la recepción del lote y verifica después sus características antes de continuar hacia Pilones y Fermentación.
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
