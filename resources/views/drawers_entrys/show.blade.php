<x-app-layout>
    @php
        $registro    = $drawers_entry ?? $drawer_entry ?? $drawersEntry ?? $entry ?? $item ?? $record ?? null;
        $claseRel    = $registro?->tobaccoClass ?? $registro?->tobacco_class ?? null;
        $claseTxt    = $claseRel?->name ?? $claseRel?->nombre ?? ($registro?->tobacco_classes_id ? 'Clase #' . $registro->tobacco_classes_id : '—');
        $routePrefix = collect(['drawers_entrys', 'drawers_entries', 'drawer_entries'])
            ->first(fn ($p) => Route::has($p . '.index')) ?? 'drawers_entrys';

        $fechaReg = '—';
        if (!empty($registro?->date_registration)) {
            try {
                $fechaReg = \Carbon\Carbon::parse($registro->date_registration)->format('d/m/Y');
            } catch (\Throwable $e) {
                $fechaReg = $registro->date_registration;
            }
        }

        $fechaCiclo = '—';
        if (!empty($registro?->date_cycle)) {
            try {
                $fechaCiclo = \Carbon\Carbon::parse($registro->date_cycle)->format('d/m/Y');
            } catch (\Throwable $e) {
                $fechaCiclo = $registro->date_cycle;
            }
        }

        $horaInicio = !empty($registro?->start_time) ? substr((string) $registro->start_time, 0, 5) : '—';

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
                        Área 04 · Proceso de Secadero
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Detalle de Entrada de Cajón
                    </h1>
                </div>

                <a href="{{ route($routePrefix . '.index') }}"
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
                            Entrada de cajón · #{{ $registro->id ?? '—' }}
                        </span>
                        <h2 class="text-xl sm:text-2xl font-bold text-white mt-0.5">
                            {{ $registro->number ?? '—' }}
                        </h2>
                    </div>

                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border self-start sm:self-auto"
                          style="background-color: rgba(246, 235, 203, 0.14); border-color: #EEDCA6; color: #F6EBCB;">
                        {{ $registro->control_oven ?? 'Horno sin asignar' }}
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Peso húmedo
                            </p>
                            <p class="text-2xl font-bold mt-1" style="color: #2d5743;">
                                {{ number_format((float) ($registro->weight_humedity ?? 0), 2, '.', ',') }}
                                <span class="text-xs font-semibold" style="color: #3A5A40;">lb</span>
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Horas programadas
                            </p>
                            <p class="text-2xl font-bold mt-1" style="color: #2d5743;">
                                {{ number_format((float) ($registro->scheduled_hours ?? 0), 1) }}
                                <span class="text-xs font-semibold" style="color: #3A5A40;">hrs</span>
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Temperatura promedio
                            </p>
                            <p class="text-2xl font-bold mt-1" style="color: #2d5743;">
                                {{ number_format((float) ($registro->average_temperature ?? 0), 1) }}
                                <span class="text-xs font-semibold" style="color: #3A5A40;">°C</span>
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl p-5 border space-y-2" style="background-color: #FFFDF7; border-color: #D4C392;">
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #2d5743;">
                            Trazabilidad y ciclo de secado
                        </p>
                        <p class="text-sm leading-relaxed" style="color: #3A5A40;">
                            Clase de tabaco: <strong>{{ $claseTxt }}</strong> ·
                            Recepción base: <strong>#{{ str_pad((string) ($registro->drying_reception_id ?? 0), 3, '0', STR_PAD_LEFT) }}</strong> ·
                            Fecha registro: <strong>{{ $fechaReg }}</strong> ·
                            Ciclo: <strong>{{ $fechaCiclo }}</strong> a las <strong>{{ $horaInicio }}</strong>.
                        </p>
                    </div>

                    <div class="rounded-2xl p-5 border space-y-2" style="background-color: #FFFDF7; border-color: #D4C392;">
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #2d5743;">
                            Observaciones
                        </p>
                        <p class="text-sm leading-relaxed" style="color: #3A5A40;">
                            {{ !empty($registro->observations) ? $registro->observations : 'Sin observaciones registradas para esta entrada.' }}
                        </p>
                    </div>

                    @if ($creadoFormateado)
                        <p class="text-xs" style="color: #8A7430;">
                            Registrado en el sistema el {{ $creadoFormateado }} · DESPANIC S.A.
                        </p>
                    @endif

                    <div class="pt-5 border-t flex flex-wrap items-center justify-between gap-3" style="border-color: #D4C392;">
                        @if (!empty($registro?->id))
                            <form action="{{ route($routePrefix . '.destroy', $registro->id) }}"
                                  method="POST"
                                  class="dp-delete-form"
                                  data-item-label="la entrada {{ $registro->number ?? '#' . $registro->id }}">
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
                            <a href="{{ route($routePrefix . '.index') }}"
                               class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                               style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                Volver
                            </a>

                            @if (!empty($registro?->id))
                                <a href="{{ route($routePrefix . '.edit', $registro->id) }}"
                                   class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                   style="background-color: #2d5743; color: #F6EBCB;">
                                    Editar entrada
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
