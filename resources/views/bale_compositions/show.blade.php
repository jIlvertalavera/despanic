<x-app-layout>
    @php
        $registro     = $bale_composition ?? $baleComposition ?? $item ?? $record ?? null;
        $pacaObj      = $registro?->bale_drying ?? $registro?->baleDrying ?? null;
        $recepcionObj = $registro?->drying_reception ?? $registro?->dryingReception ?? null;

        $codigoPaca   = $pacaObj?->bale_code ?? ('Paca #' . ($registro->bale_drying_id ?? '—'));
        $recepcionTxt = 'Rec #' . ($registro->drying_reception_id ?? '—');

        $fechaRecepcion = null;
        if (!empty($recepcionObj?->date_income)) {
            try {
                $fechaRecepcion = \Carbon\Carbon::parse($recepcionObj->date_income)->format('d/m/Y');
            } catch (\Throwable $e) {
                $fechaRecepcion = $recepcionObj->date_income;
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
                        Área 04 · Secadero y Empaque
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Detalle de Composición de Paca
                    </h1>
                </div>

                <a href="{{ route('bale_compositions.index') }}"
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
                            Composición de paca · #{{ $registro->id ?? '—' }}
                        </span>
                        <h2 class="text-xl sm:text-2xl font-bold text-white mt-0.5 font-mono">
                            {{ $codigoPaca }}
                        </h2>
                    </div>

                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border self-start sm:self-auto font-mono"
                          style="background-color: rgba(246, 235, 203, 0.14); border-color: #EEDCA6; color: #F6EBCB;">
                        {{ $recepcionTxt }}
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Libras aportadas
                            </p>
                            <p class="text-2xl font-bold mt-1" style="color: #2d5743;">
                                {{ number_format((float) ($registro->pounds_contributed ?? 0), 2, '.', ',') }}
                                <span class="text-xs font-semibold" style="color: #3A5A40;">lb</span>
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Remanente
                            </p>
                            <p class="text-2xl font-bold mt-1" style="color: #2d5743;">
                                {{ number_format((float) ($registro->remant ?? 0), 2, '.', ',') }}
                                <span class="text-xs font-semibold" style="color: #3A5A40;">lb</span>
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Recepción de origen
                            </p>
                            <p class="text-lg font-bold mt-1.5 font-mono" style="color: #2d5743;">
                                {{ $recepcionTxt }}
                            </p>
                            @if ($fechaRecepcion)
                                <p class="text-xs mt-0.5" style="color: #8A7430;">{{ $fechaRecepcion }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl p-5 border space-y-2" style="background-color: #FFFDF7; border-color: #D4C392;">
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #2d5743;">
                            Trazabilidad de composición
                        </p>
                        <p class="text-sm leading-relaxed" style="color: #3A5A40;">
                            La recepción de secado <strong>{{ $recepcionTxt }}</strong> aportó
                            <strong>{{ number_format((float) ($registro->pounds_contributed ?? 0), 2, '.', ',') }} lb</strong>
                            a la paca de destino <strong>{{ $codigoPaca }}</strong>, dejando un remanente registrado de
                            <strong>{{ number_format((float) ($registro->remant ?? 0), 2, '.', ',') }} lb</strong>.
                        </p>
                    </div>

                    @if ($creadoFormateado)
                        <p class="text-xs" style="color: #8A7430;">
                            Registrado en el sistema el {{ $creadoFormateado }} · DESPANIC S.A.
                        </p>
                    @endif

                    <div class="pt-5 border-t flex flex-wrap items-center justify-between gap-3" style="border-color: #D4C392;">
                        @if (!empty($registro?->id))
                            <form action="{{ route('bale_compositions.destroy', $registro->id) }}"
                                  method="POST"
                                  class="dp-delete-form"
                                  data-item-label="la composición #{{ $registro->id }} de {{ $codigoPaca }}">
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
                            <a href="{{ route('bale_compositions.index') }}"
                               class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                               style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                Volver
                            </a>

                            @if (!empty($registro?->id))
                                <a href="{{ route('bale_compositions.edit', $registro->id) }}"
                                   class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                   style="background-color: #2d5743; color: #F6EBCB;">
                                    Editar composición
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
