<x-app-layout>
    @php
        $clase = $tobaccoClass ?? $tobacco_class ?? $class ?? null;
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        {{ __('Detalle de Clase de Tabaco') }}
                    </h1>
                </div>

                <a href="{{ route('tobacco_classes.index') }}"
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
                            Información de clase · #{{ isset($clase->id) ? str_pad((string) $clase->id, 2, '0', STR_PAD_LEFT) : '—' }}
                        </span>
                        <h2 class="text-xl sm:text-2xl font-bold text-white mt-0.5">
                            {{ $clase->name ?? 'Clase sin nombre' }}
                        </h2>
                    </div>

                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border self-start sm:self-auto"
                          style="background-color: rgba(246, 235, 203, 0.14); border-color: #EEDCA6; color: #F6EBCB;">
                        {{ $clase->code ?? '—' }}
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Tipo
                            </p>
                            <p class="text-xl font-bold mt-1" style="color: #2d5743;">
                                {{ $clase->type ?? '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Calidad
                            </p>
                            <p class="text-lg font-bold mt-1.5" style="color: #2d5743;">
                                {{ $clase->quality_status ?? '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Tamaño
                            </p>
                            <p class="text-lg font-bold mt-1.5" style="color: #2d5743;">
                                {{ $clase->size ?? '—' }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl p-5 border space-y-2" style="background-color: #FFFDF7; border-color: #D4C392;">
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #2d5743;">
                            Ficha técnica de clasificación
                        </p>
                        <p class="text-sm leading-relaxed" style="color: #3A5A40;">
                            Clase <strong>{{ $clase->name ?? '—' }}</strong> bajo el código
                            <strong>{{ $clase->code ?? '—' }}</strong>, tipo <strong>{{ $clase->type ?? '—' }}</strong>,
                            calidad <strong>{{ $clase->quality_status ?? '—' }}</strong> y tamaño
                            <strong>{{ $clase->size ?? '—' }}</strong>.
                        </p>
                    </div>

                    <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('tobacco_classes.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Volver al listado
                        </a>

                        @if ($clase)
                            <a href="{{ route('tobacco_classes.edit', $clase) }}"
                               class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                               style="background-color: #2d5743; color: #F6EBCB;">
                                Editar Registro
                            </a>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
