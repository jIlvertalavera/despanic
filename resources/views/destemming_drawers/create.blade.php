<x-app-layout>
    @php
        $pilonsList   = $pilons ?? collect();
        $clasesList   = $tobacco_classes ?? $tobaccoClasses ?? $classes ?? collect();
        $ultimoId     = \App\Models\DestemmingDrawer::max('id') ?? 0;
        $siguienteNum = $nextDrawerNumber ?? $next_drawer_number ?? ('CAJ-' . str_pad((string) ($ultimoId + 1), 3, '0', STR_PAD_LEFT));
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Nuevo Cajón de Despalillo
                    </h1>
                </div>

                <a href="{{ route('destemming_drawers.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('destemming_drawers.store') }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Registro de cajón de tabaco despalillado
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="drawer_number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Número de cajón
                            </label>
                            <input type="text"
                                   id="drawer_number"
                                   name="drawer_number"
                                   value="{{ old('drawer_number', $siguienteNum) }}"
                                   placeholder="Ej. CAJ-001"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('drawer_number')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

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
                            <label for="tobacco_classes_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Clase de tabaco
                            </label>
                            <select id="tobacco_classes_id"
                                    name="tobacco_classes_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <option value="">Selecciona una clase de tabaco...</option>
                                @foreach ($clasesList as $clase)
                                    <option value="{{ $clase->id }}" @selected(old('tobacco_classes_id') == $clase->id)>
                                        {{ $clase->name ?? $clase->nombre ?? $clase->description }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tobacco_classes_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pounds_tripe" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Libras de tripa (Lbs)
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0.1"
                                       id="pounds_tripe"
                                       name="pounds_tripe"
                                       value="{{ old('pounds_tripe') }}"
                                       placeholder="0.00"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('pounds_tripe')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="collection_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Fecha de recolección
                        </label>
                        <input type="date"
                               id="collection_date"
                               name="collection_date"
                               value="{{ old('collection_date', date('Y-m-d')) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                               style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                        @error('collection_date')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('destemming_drawers.index') }}"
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
