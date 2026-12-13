<x-app-layout>
    @php
        $registro = $destemming_delivery ?? $destemmingDelivery ?? $delivery ?? $item ?? $record ?? null;
        $pilon    = $registro?->pilon ?? null;
        $prep     = $registro?->destemmingPreparation ?? $registro?->preparation ?? null;
        $sacos    = (int) ($registro->bags_delivered ?? 0);

        $fechaFormateada = '—';
        if (!empty($registro?->delivery_date)) {
            try {
                $fechaFormateada = \Carbon\Carbon::parse($registro->delivery_date)->format('d/m/Y');
            } catch (\Throwable $e) {
                $fechaFormateada = $registro->delivery_date;
            }
        }

        $creadoFormateado = null;
        if (!empty($registro?->created_at)) {
            try {
                $creadoFormateado = \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i');
            } catch (\Throwable $e) {
                $creadoFormateado = null;
            }
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Detalle de Entrega
                    </h1>
                </div>

                <a href="{{ route('destemming_deliveries.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver al listado</span>
                </a>
            </div>

            <div class="rounded-3xl border shadow-sm overflow-hidden"
                 style="background-color: #F6EBCB; border-color: #D4C392;">

                <div class="px-6 sm:px-8 py-5 border-b flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                     style="background-color: #2d5743; border-color: #234434;">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                            Entrega a despalillo · #{{ $registro->id ?? '—' }}
                        </span>
                        <h2 class="text-xl sm:text-2xl font-bold text-white mt-0.5">
                            {{ $pilon?->number ?? 'Pilón #' . ($registro->pilon_id ?? '—') }}
                        </h2>
                    </div>

                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border self-start sm:self-auto"
                          style="background-color: rgba(246, 235, 203, 0.14); border-color: #EEDCA6; color: #F6EBCB;">
                        {{ $sacos }} {{ $sacos === 1 ? 'saco' : 'sacos' }}
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Sacos entregados
                            </p>
                            <p class="text-2xl font-bold mt-1" style="color: #2d5743;">
                                {{ $sacos }}
                                <span class="text-xs font-semibold" style="color: #3A5A40;">{{ $sacos === 1 ? 'saco' : 'sacos' }}</span>
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Preparación base
                            </p>
                            <p class="text-lg font-bold mt-1.5" style="color: #2d5743;">
                                PREP #{{ str_pad((string) ($registro->destemming_preparation_id ?? 0), 3, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Fecha de entrega
                            </p>
                            <p class="text-lg font-bold mt-1.5" style="color: #2d5743;">
                                {{ $fechaFormateada }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl p-5 border space-y-2" style="background-color: #FFFDF7; border-color: #D4C392;">
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #2d5743;">
                            Trazabilidad de origen
                        </p>
                        @if ($prep)
                            <p class="text-sm leading-relaxed" style="color: #3A5A40;">
                                Despachado desde la <strong>Preparación #{{ str_pad((string) $prep->id, 3, '0', STR_PAD_LEFT) }}</strong>
                                ({{ $prep->bag_quantity ?? 0 }} sacos preparados · {{ number_format((float) ($prep->pound_entry ?? 0), 2, '.', ',') }} lb)
                                proveniente del pilón <strong>{{ $pilon?->number ?? '#' . ($registro->pilon_id ?? '—') }}</strong>.
                            </p>
                        @else
                            <p class="text-sm leading-relaxed" style="color: #3A5A40;">
                                Entrega vinculada a la preparación #{{ $registro->destemming_preparation_id ?? '—' }} y pilón {{ $pilon?->number ?? '#' . ($registro->pilon_id ?? '—') }}.
                            </p>
                        @endif
                    </div>

                    @if ($creadoFormateado)
                        <p class="text-xs" style="color: #8A7430;">
                            Registrado en el sistema el {{ $creadoFormateado }} · DESPANIC S.A.
                        </p>
                    @endif

                    <div class="pt-5 border-t flex flex-wrap items-center justify-between gap-3" style="border-color: #D4C392;">
                        @if (!empty($registro?->id))
                            <form action="{{ route('destemming_deliveries.destroy', $registro->id) }}"
                                  method="POST"
                                  class="dp-delete-form"
                                  data-item-label="la entrega #{{ $registro->id }} ({{ $pilon?->number ?? 'Pilón #' . $registro->pilon_id }})">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:opacity-90"
                                        style="background-color: #F6EBCB; border-color: #C59B27; color: #8A5A10;">
                                    Eliminar
                                </button>
                            </form>
                        @endif

                        <div class="flex items-center gap-3 ml-auto">
                            <a href="{{ route('destemming_deliveries.index') }}"
                               class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                               style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                Volver
                            </a>

                            @if (!empty($registro?->id))
                                <a href="{{ route('destemming_deliveries.edit', $registro->id) }}"
                                   class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                   style="background-color: #2d5743; color: #F6EBCB;">
                                    Editar entrega
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
