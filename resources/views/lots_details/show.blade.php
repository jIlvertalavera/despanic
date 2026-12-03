<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        ÁREA 01 · RECEPCIÓN DE MATERIA PRIMA
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #2d5743;">
                        {{ __('Detalle de Lote') }}
                    </h2>
                </div>
                <div class="flex items-center gap-4 pt-2">
                    <a href="{{ route('lots_details.edit', $lot_detail->id) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition hover:opacity-95 shadow-sm"
                       style="background-color: #2d5743; color: #F6EBCB;">
                        Editar
                    </a>
                    <a href="{{ route('lots_details.index') }}"
                       class="text-sm font-semibold hover:underline transition"
                       style="color: #3A5A40;">
                        ← Volver
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl shadow-md border" style="background-color: #F6EBCB; border-color: #D4C392;">

                <div class="px-7 py-4 flex items-center justify-between" style="background-color: #2d5743;">
                    <span class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                        INFORMACIÓN DE DETALLE #{{ str_pad($lot_detail->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest text-white/90">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-7 sm:p-8 space-y-6">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider mb-2" style="color: #3A5A40;">
                            RECEPCIÓN DE LOTE
                        </p>
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-semibold border"
                              style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Recepción #{{ $lot_detail->lots_reception_id }}
                            @if ($lot_detail->lots_reception)
                                · {{ $lot_detail->lots_reception->producer }}
                            @endif
                        </span>
                    </div>

                    <hr class="border-t" style="border-color: #DFCFA3;">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider mb-1.5" style="color: #3A5A40;">
                                NÚMERO DE CORTE
                            </p>
                            <p class="text-xl font-bold" style="color: #2d5743;">
                                {{ $lot_detail->cut_number }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider mb-1.5" style="color: #3A5A40;">
                                LIBRAS
                            </p>
                            <p class="text-xl font-bold" style="color: #2d5743;">
                                {{ number_format((float) $lot_detail->pounds, 2) }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider mb-2" style="color: #3A5A40;">
                            CALIDAD
                        </p>
                        <span class="inline-flex items-center px-3.5 py-1 rounded-lg text-sm font-semibold border"
                              style="background-color: #EDE0B8; border-color: #C59B27; color: #2d5743;">
                            {{ $lot_detail->quality }}
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>