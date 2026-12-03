<x-app-layout>
    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · FERMENTACIÓN EN PILONES
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #181A18;">
                        {{ __('Detalle de Origen de Pilón') }}
                    </h2>
                </div>
                <a href="{{ route('pilon_origins.index') }}"
                   class="text-sm font-semibold hover:underline transition"
                   style="color: #181A18;">
                    ← Volver
                </a>
            </div>

            @php
                $pilonNombre = $pilon_origin->pilons->number ?? $pilon_origin->pilon->number ?? ('Pilón #' . $pilon_origin->pilon_id);
                $loteNombre = $pilon_origin->lots_reception->lot_number ?? $pilon_origin->lots_reception->code ?? ('Lote #' . $pilon_origin->lot_reception_id);
            @endphp

            <div class="overflow-hidden rounded-3xl border shadow-sm"
                 style="background-color: #FCF8EC; border-color: #DEC994;">

                <div class="px-7 py-4 flex items-center justify-between"
                     style="background-color: #284B39; color: #FCF8EC;">
                    <span class="text-xs font-bold uppercase tracking-widest">
                        INFORMACIÓN DE ORIGEN #{{ str_pad($pilon_origin->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-7 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-4 rounded-2xl border"
                             style="background-color: #FFFFFF; border-color: #DEC994;">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                                PILÓN DESTINO
                            </p>
                            <p class="mt-1.5 text-base font-bold" style="color: #181A18;">
                                {{ $pilonNombre }}
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border"
                             style="background-color: #FFFFFF; border-color: #DEC994;">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                                LOTE DE RECEPCIÓN
                            </p>
                            <p class="mt-1.5 text-base font-bold" style="color: #181A18;">
                                {{ $loteNombre }}
                                @if (!empty($pilon_origin->lots_reception->producer))
                                    <span class="text-sm font-semibold" style="color: #3B5E4B;">
                                        · {{ $pilon_origin->lots_reception->producer }}
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl border"
                         style="background-color: #FFFFFF; border-color: #DEC994;">
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                            LIBRAS APORTADAS
                        </p>
                        <p class="mt-1.5 text-lg font-extrabold" style="color: #284B39;">
                            {{ number_format((float) $pilon_origin->pounds_contributed, 2) }} lb
                        </p>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('pilon_origins.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #F5E9C6; border-color: #DEC994; color: #181A18;">
                            Volver al listado
                        </a>
                        <a href="{{ route('pilon_origins.edit', $pilon_origin->id) }}"
                           class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm"
                           style="background-color: #284B39; color: #FCF8EC;">
                            Editar Registro
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
