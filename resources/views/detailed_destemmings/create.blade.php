<x-app-layout>
    @php
        $entregasList = $destemming_deliverys ?? $destemming_deliveries ?? $deliveries ?? collect();
        $routePrefix  = Route::has('detailed_destemmings.store') ? 'detailed_destemmings' : 'detailed_destemming';
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Nuevo Despalillo Detallado
                    </h1>
                </div>

                <a href="{{ route($routePrefix . '.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route($routePrefix . '.store') }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Registro de clasificación por entrega base
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div>
                        <label for="destemming_delivery_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Entrega base
                        </label>
                        <select id="destemming_delivery_id"
                                name="destemming_delivery_id"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <option value="">Selecciona una entrega base...</option>
                            @foreach ($entregasList as $entrega)
                                @php
                                    $pilonLabel = $entrega->pilon?->number ?? ('Pilón #' . $entrega->pilon_id);
                                    $fechaLabel = '';
                                    if (!empty($entrega->delivery_date)) {
                                        try {
                                            $fechaLabel = \Carbon\Carbon::parse($entrega->delivery_date)->format('d/m/Y');
                                        } catch (\Throwable $e) {
                                            $fechaLabel = $entrega->delivery_date;
                                        }
                                    }
                                @endphp
                                <option value="{{ $entrega->id }}" @selected(old('destemming_delivery_id') == $entrega->id)>
                                    Entrega #{{ str_pad((string) $entrega->id, 3, '0', STR_PAD_LEFT) }}
                                    · {{ $pilonLabel }}
                                    · {{ $entrega->bags_delivered }} bolsas
                                    {{ $fechaLabel ? '· ' . $fechaLabel : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('destemming_delivery_id')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="class" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Clase
                            </label>
                            <input type="text"
                                   id="class"
                                   name="class"
                                   list="dp-destemming-classes"
                                   value="{{ old('class') }}"
                                   placeholder="Ej. Primera / Viso / Seco / Ligero"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <datalist id="dp-destemming-classes">
                                <option value="Primera"></option>
                                <option value="Segunda"></option>
                                <option value="Viso"></option>
                                <option value="Seco"></option>
                                <option value="Ligero"></option>
                                <option value="Banda"></option>
                            </datalist>
                            @error('class')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Libras (Lbs)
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
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route($routePrefix . '.index') }}"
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
