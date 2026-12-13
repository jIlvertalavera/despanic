<x-app-layout>
    @php
        $registro   = $destemming_preparation ?? $destemmingPreparation ?? $preparation ?? $item ?? $record ?? null;
        $pilonsList = $pilons ?? collect();

        $fechaValor = old('wet_date');
        if (!$fechaValor && !empty($registro?->wet_date)) {
            try {
                $fechaValor = \Carbon\Carbon::parse($registro->wet_date)->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaValor = $registro->wet_date;
            }
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Preparación
                    </h1>
                </div>

                <a href="{{ route('destemming_preparations.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('destemming_preparations.update', $registro->id) }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf
                @method('PUT')

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Actualización de preparación · #{{ $registro->id }}
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-5">
                    <div>
                        <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Pilón de origen
                        </label>
                        <select id="pilon_id"
                                name="pilon_id"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @foreach ($pilonsList as $pilon)
                                <option value="{{ $pilon->id }}" @selected(old('pilon_id', $registro->pilon_id) == $pilon->id)>
                                    {{ $pilon->number }} · {{ $pilon->status }} · {{ number_format((float) $pilon->weight, 2) }} lbs
                                </option>
                            @endforeach
                        </select>
                        @error('pilon_id')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="wet_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Fecha de mojado
                        </label>
                        <input type="date"
                               id="wet_date"
                               name="wet_date"
                               value="{{ $fechaValor }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('wet_date')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bag_quantity" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Cantidad de sacos
                        </label>
                        <input type="number"
                               step="1"
                               min="1"
                               id="bag_quantity"
                               name="bag_quantity"
                               value="{{ old('bag_quantity', $registro->bag_quantity ?? 0) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('bag_quantity')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pound_entry" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Libras ingresadas (Lbs)
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   step="0.01"
                                   min="0.1"
                                   id="pound_entry"
                                   name="pound_entry"
                                   value="{{ old('pound_entry', $registro->pound_entry ?? 0) }}"
                                   required
                                   class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                        </div>
                        @error('pound_entry')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('destemming_preparations.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Actualizar preparación
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
