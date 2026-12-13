<x-app-layout>
    @php
        $pilonsList = $pilons ?? collect();
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Nueva Vena de Despalillo
                    </h1>
                </div>

                <a href="{{ route('vein_destemmings.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('vein_destemmings.store') }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Registro de pesaje de vena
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
                                        {{ $pilon->number }} · {{ $pilon->status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_weighing" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Fecha de pesaje
                            </label>
                            <input type="date"
                                   id="date_weighing"
                                   name="date_weighing"
                                   value="{{ old('date_weighing', date('Y-m-d')) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('date_weighing')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount_bags" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Cantidad de bolsas
                            </label>
                            <input type="number"
                                   step="1"
                                   min="1"
                                   id="amount_bags"
                                   name="amount_bags"
                                   value="{{ old('amount_bags') }}"
                                   placeholder="Ej. 8"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('amount_bags')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="total_pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Libras totales (Lbs)
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0.1"
                                       id="total_pounds"
                                       name="total_pounds"
                                       value="{{ old('total_pounds') }}"
                                       placeholder="0.00"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('total_pounds')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="vein_destemming" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Detalle / Referencia de vena (opcional)
                        </label>
                        <input type="text"
                               id="vein_destemming"
                               name="vein_destemming"
                               value="{{ old('vein_destemming') }}"
                               placeholder="Ej. Vena seca, turno mañana o nota breve"
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('vein_destemming')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('vein_destemmings.index') }}"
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
