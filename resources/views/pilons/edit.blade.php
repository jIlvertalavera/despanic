<x-app-layout>
    @php
        $registro = $pilon ?? $item ?? $record ?? null;

        $fechaValor = old('assembly_date');
        if (!$fechaValor && !empty($registro?->assembly_date)) {
            try {
                $fechaValor = \Carbon\Carbon::parse($registro->assembly_date)->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaValor = $registro->assembly_date;
            }
        }

        $estadoActual   = old('status', $registro->status ?? 'Activo');
        $opcionesEstado = ['Activo', 'En Fermentación', 'Finalizado'];
        if ($estadoActual && !in_array($estadoActual, $opcionesEstado, true)) {
            array_unshift($opcionesEstado, $estadoActual);
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 02 · Pilones y Fermentación
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Pilón
                    </h1>
                </div>

                <a href="{{ route('pilons.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('pilons.update', $registro->id) }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf
                @method('PUT')

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Actualización de pilón · #{{ $registro->id }}
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-5">
                    <div>
                        <label for="number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Número / Código de pilón
                        </label>
                        <input type="text"
                               id="number"
                               name="number"
                               value="{{ old('number', $registro->number ?? '') }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('number')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="assembly_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Fecha de armado
                        </label>
                        <input type="date"
                               id="assembly_date"
                               name="assembly_date"
                               value="{{ $fechaValor }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('assembly_date')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="weight" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Peso total (Lbs)
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   id="weight"
                                   name="weight"
                                   value="{{ old('weight', $registro->weight ?? 0) }}"
                                   required
                                   class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                        </div>
                        @error('weight')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Estado
                        </label>
                        <select id="status"
                                name="status"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @foreach ($opcionesEstado as $opcion)
                                <option value="{{ $opcion }}" @selected($estadoActual === $opcion)>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('pilons.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Actualizar pilón
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
