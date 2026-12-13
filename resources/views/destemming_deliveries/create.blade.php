<x-app-layout>
    @php
        $pilonsList   = $pilons ?? collect();
        $preparations = $destemming_preparations ?? $destemmingPreparations ?? $preparations ?? collect();
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Nueva Entrega a Despalillo
                    </h1>
                </div>

                <a href="{{ route('destemming_deliveries.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('destemming_deliveries.store') }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Registro de despacho de sacos
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Pilón de origen
                            </label>
                            <select id="pilon_id"
                                    name="pilon_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <option value="">Selecciona un pilón...</option>
                                @foreach ($pilonsList as $pilon)
                                    <option value="{{ $pilon->id }}" @selected(old('pilon_id') == $pilon->id)>
                                        {{ $pilon->number }} · {{ $pilon->status }} · {{ number_format((float) $pilon->weight, 2) }} lbs
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="destemming_preparation_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Preparación base
                            </label>
                            <select id="destemming_preparation_id"
                                    name="destemming_preparation_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <option value="">Selecciona una preparación...</option>
                                @foreach ($preparations as $prep)
                                    <option value="{{ $prep->id }}" @selected(old('destemming_preparation_id') == $prep->id)>
                                        Prep #{{ str_pad((string) $prep->id, 3, '0', STR_PAD_LEFT) }}
                                        · {{ $prep->pilon?->number ?? 'Pilón #' . $prep->pilon_id }}
                                        · {{ $prep->bag_quantity }} sacos ({{ number_format((float) $prep->pound_entry, 2) }} lbs)
                                    </option>
                                @endforeach
                            </select>
                            @error('destemming_preparation_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="delivery_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Fecha de entrega
                            </label>
                            <input type="date"
                                   id="delivery_date"
                                   name="delivery_date"
                                   value="{{ old('delivery_date', date('Y-m-d')) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('delivery_date')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bags_delivered" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Sacos entregados
                            </label>
                            <input type="number"
                                   step="1"
                                   min="1"
                                   id="bags_delivered"
                                   name="bags_delivered"
                                   value="{{ old('bags_delivered') }}"
                                   placeholder="Ej. 10"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('bags_delivered')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('destemming_deliveries.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-sm font-semibold transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Guardar
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
