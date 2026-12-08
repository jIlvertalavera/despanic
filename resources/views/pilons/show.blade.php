<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · TRAZABILIDAD DE PILÓN
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        Pilón {{ $pilon->number }}
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('pilons.edit', $pilon->id) }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-bold transition hover:opacity-90"
                       style="background-color: #284B39; color: #FCF8EC;">
                        Editar Pilón
                    </a>
                    <a href="{{ route('pilons.index') }}"
                       class="px-4 py-2.5 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                       style="background-color: #FCF8EC; border-color: #C59B27; color: #284B39;">
                        ← Volver al listado
                    </a>
                </div>
            </div>

            {{-- Ficha principal --}}
            <div class="rounded-3xl border p-6 sm:p-8 shadow-sm" style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl border p-4" style="background-color: #F6EBCB; border-color: #DEC994;">
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">Código</p>
                        <p class="text-xl font-extrabold mt-1" style="color: #284B39;">{{ $pilon->number }}</p>
                    </div>
                    <div class="rounded-2xl border p-4" style="background-color: #F6EBCB; border-color: #DEC994;">
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">Peso Armado</p>
                        <p class="text-xl font-extrabold mt-1" style="color: #181A18;">{{ number_format((float) $pilon->weight, 2) }} lbs</p>
                    </div>
                    <div class="rounded-2xl border p-4" style="background-color: #F6EBCB; border-color: #DEC994;">
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">Fecha de Armado</p>
                        <p class="text-xl font-extrabold mt-1" style="color: #181A18;">
                            {{ optional($pilon->assembly_date)->format('d/m/Y') ?? $pilon->assembly_date }}
                        </p>
                    </div>
                    <div class="rounded-2xl border p-4" style="background-color: #F6EBCB; border-color: #DEC994;">
                        <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">Estado Actual</p>
                        <p class="text-xl font-extrabold mt-1" style="color: #284B39;">{{ $pilon->status }}</p>
                    </div>
                </div>
            </div>

            {{-- Orígenes de lote y Temperaturas --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-3xl border p-6 shadow-sm" style="background-color: #FCF8EC; border-color: #DEC994;">
                    <h3 class="text-base font-extrabold mb-3" style="color: #284B39;">Lotes de Origen</h3>
                    <div class="space-y-2.5 text-sm">
                        @forelse ($pilon->pilonOrigins as $origen)
                            <div class="flex items-center justify-between rounded-xl border px-4 py-2.5"
                                 style="background-color: #FFFFFF; border-color: #DEC994;">
                                <div>
                                    <p class="font-bold" style="color: #181A18;">
                                        Lote #{{ $origen->lots_reception_id }} · {{ $origen->lotsReception?->producer ?? 'Productor' }}
                                    </p>
                                    <p class="text-xs" style="color: #6B5B28;">
                                        {{ $origen->lotsReception?->origin ?? '' }}
                                    </p>
                                </div>
                                <span class="font-extrabold" style="color: #284B39;">
                                    {{ number_format((float) $origen->pounds_contributed, 2) }} lbs
                                </span>
                            </div>
                        @empty
                            <p class="text-xs" style="color: #6B5B28;">Sin orígenes de lote vinculados.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl border p-6 shadow-sm" style="background-color: #FCF8EC; border-color: #DEC994;">
                    <h3 class="text-base font-extrabold mb-3" style="color: #284B39;">Lecturas de Temperatura</h3>
                    <div class="space-y-2.5 text-sm">
                        @forelse ($pilon->temperatures as $temp)
                            <div class="flex items-center justify-between rounded-xl border px-4 py-2.5"
                                 style="background-color: #FFFFFF; border-color: #DEC994;">
                                <span class="text-xs font-medium" style="color: #6B5B28;">
                                    {{ optional($temp->date_time)->format('d/m/Y H:i') ?? $temp->date_time }}
                                </span>
                                <span class="font-extrabold"
                                      style="color: {{ (float) $temp->temperature_fahrenheit >= 130 ? '#B91C1C' : '#284B39' }};">
                                    {{ number_format((float) $temp->temperature_fahrenheit, 2) }} °F
                                </span>
                            </div>
                        @empty
                            <p class="text-xs" style="color: #6B5B28;">Sin lecturas térmicas registradas.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
