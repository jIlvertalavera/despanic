<x-app-layout>
    @php
        $registro   = $event ?? $item ?? $record ?? null;
        $pilonsList = $pilons ?? collect();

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
                        Área 02 · Pilones y Fermentación
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Evento de Pilón
                    </h1>
                </div>

                <a href="{{ route('events.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('events.update', $registro->id) }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf
                @method('PUT')

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Actualización de evento · #{{ $registro->id }}
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-5">
                    <div>
                        <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Pilón asociado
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
                        <label for="type" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Tipo de evento
                        </label>
                        <input type="text"
                               id="type"
                               name="type"
                               list="dp-event-types"
                               value="{{ old('type', $registro->type ?? '') }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        <datalist id="dp-event-types">
                            <option value="Virado"></option>
                            <option value="Humectación"></option>
                            <option value="Inspección"></option>
                            <option value="Muestreo"></option>
                            <option value="Reubicación"></option>
                            <option value="Desarmado"></option>
                        </datalist>
                        @error('type')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Fecha del evento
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
                        <a href="{{ route('events.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Actualizar evento
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
