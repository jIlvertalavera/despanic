<x-app-layout>
    @php
        $receptions = $lots_receptions ?? $lotsReceptions ?? $lots_Receptions ?? collect();
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 01 · Recepción de Materia Prima
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Nuevo Detalle de Lote
                    </h1>
                </div>

                <a href="{{ route('lots_details.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('lots_details.store') }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Registro de corte y clasificación
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div>
                        <label for="lots_reception_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Lote recibido
                        </label>
                        <select id="lots_reception_id"
                                name="lots_reception_id"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <option value="">Selecciona un lote de recepción...</option>
                            @foreach ($receptions as $lote)
                                <option value="{{ $lote->id }}" @selected(old('lots_reception_id') == $lote->id)>
                                    Lote #{{ str_pad((string) $lote->id, 3, '0', STR_PAD_LEFT) }}
                                    · {{ $lote->producer }} ({{ $lote->origin }})
                                    · {{ number_format((float) $lote->pounds_received, 2) }} lbs
                                </option>
                            @endforeach
                        </select>
                        @error('lots_reception_id')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="cut_number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Número / Tipo de corte
                            </label>
                            <input type="text"
                                   id="cut_number"
                                   name="cut_number"
                                   value="{{ old('cut_number') }}"
                                   maxlength="50"
                                   placeholder="Ej. Primer Corte / Viso"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('cut_number')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="quality" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Calidad
                            </label>
                            <input type="text"
                                   id="quality"
                                   name="quality"
                                   value="{{ old('quality') }}"
                                   maxlength="50"
                                   placeholder="Ej. Primera / Capa / Banda"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('quality')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Peso del corte (Lbs)
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   step="0.01"
                                   min="0.1"
                                   id="pounds"
                                   name="pounds"
                                   value="{{ old('pounds') }}"
                                   placeholder="0.00"
                                   required
                                   class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                        </div>
                        @error('pounds')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('lots_details.index') }}"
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
