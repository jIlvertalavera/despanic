<x-app-layout>
    @php
        $registro = $lots_reception ?? $lotReception ?? $reception ?? $lot ?? null;

        $fechaValor = old('date');
        if (!$fechaValor && !empty($registro?->date)) {
            try {
                $fechaValor = \Carbon\Carbon::parse($registro->date)->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaValor = $registro->date;
            }
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 01 · Recepción de Materia Prima
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Recepción
                    </h1>
                </div>

                <a href="{{ route('lots_receptions.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('lots_receptions.update', $registro->id) }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf
                @method('PUT')

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Actualización de lote recibido
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-5">
                    <div>
                        <label for="producer" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Productor
                        </label>
                        <input type="text"
                               id="producer"
                               name="producer"
                               value="{{ old('producer', $registro->producer ?? '') }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('producer')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="origin" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Origen
                        </label>
                        <input type="text"
                               id="origin"
                               name="origin"
                               value="{{ old('origin', $registro->origin ?? '') }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('origin')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Fecha de recepción
                        </label>
                        <input type="date"
                               id="date"
                               name="date"
                               value="{{ $fechaValor }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('date')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pounds_received" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Libras recibidas (Lbs)
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   id="pounds_received"
                                   name="pounds_received"
                                   value="{{ old('pounds_received', $registro->pounds_received ?? 0) }}"
                                   required
                                   class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                        </div>
                        @error('pounds_received')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="observations" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Observaciones
                        </label>
                        <textarea id="observations"
                                  name="observations"
                                  rows="4"
                                  class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                  style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">{{ old('observations', $registro->observations ?? '') }}</textarea>
                        @error('observations')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('lots_receptions.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Actualizar recepción
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
