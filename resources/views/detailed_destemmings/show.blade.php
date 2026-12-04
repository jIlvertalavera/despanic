<x-app-layout>
    @php
        $detail = $detailedDestemming ?? $detailed_destemming ?? $detail ?? null;
        $fechaReg = !empty($detail->registration_date)
            ? \Carbon\Carbon::parse($detail->registration_date)->format('d/m/Y')
            : '—';
        $claseNombre = $detail->tobacco_class->name
            ?? $detail->tobacco_class->class_name
            ?? $detail->tobaccoClass->name
            ?? ('Clase #' . $detail->tobacco_classes_id);
    @endphp

    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Detalle de Despalillo Detallado') }}
                    </h2>
                </div>
                <a href="{{ route('detailed_destemmings.index') }}"
                   class="text-sm font-semibold hover:underline transition"
                   style="color: #284B39;">
                    ← Volver
                </a>
            </div>

            <div class="overflow-hidden rounded-3xl border shadow-sm"
                 style="background-color: #F8F0D8; border-color: #DEC994;">

                <div class="px-7 py-4 flex items-center justify-between"
                     style="background-color: #284B39; color: #F6EBCB;">
                    <span class="text-xs font-bold uppercase tracking-widest">
                        INFORMACIÓN DE REGISTRO DETALLADO #{{ str_pad($detail->id, 2, '0', STR_PAD_LEFT) }}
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
                                FECHA DE REGISTRO
                            </p>
                            <p class="mt-1.5 text-base font-bold" style="color: #181A18;">
                                {{ $fechaReg }}
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border"
                             style="background-color: #FFFFFF; border-color: #DEC994;">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                                ENTREGA BASE
                            </p>
                            <p class="mt-1.5 text-base font-bold" style="color: #181A18;">
                                Entrega #{{ $detail->destemming_delivery_id }}
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border"
                             style="background-color: #FFFFFF; border-color: #DEC994;">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                                CLASE DE TABACO
                            </p>
                            <p class="mt-1.5 text-base font-bold" style="color: #181A18;">
                                {{ $claseNombre }}
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border"
                             style="background-color: #FFFFFF; border-color: #DEC994;">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                                SEMANA Y DÍAS
                            </p>
                            <p class="mt-1.5 text-base font-bold" style="color: #181A18;">
                                {{ $detail->detailed_week ?: 'N/A' }} ({{ $detail->days ?? 0 }} días)
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border"
                             style="background-color: #FFFFFF; border-color: #DEC994;">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                                LIBRAS TRIPA
                            </p>
                            <p class="mt-1.5 text-lg font-extrabold" style="color: #284B39;">
                                {{ number_format((float) $detail->pounds_tripe, 2, '.', ',') }} lb
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl border"
                             style="background-color: #FFFFFF; border-color: #DEC994;">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color: #8A7430;">
                                LIBRAS PICADURA
                            </p>
                            <p class="mt-1.5 text-lg font-extrabold" style="color: #284B39;">
                                {{ number_format((float) $detail->pounds_sting, 2, '.', ',') }} lb
                            </p>
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('detailed_destemmings.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Volver al listado
                        </a>
                        <a href="{{ route('detailed_destemmings.edit', $detail->id) }}"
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
