<x-app-layout>
    @php
        $registro       = $detailed_destemming ?? $detailedDestemming ?? $detail ?? $item ?? $record ?? null;
        $entregasList   = $destemming_deliverys ?? $destemming_deliveries ?? $deliveries ?? collect();
        $clasesCatalogo = $tobacco_classes ?? $tobaccoClasses ?? $classes ?? $clases ?? collect();
        $routePrefix    = Route::has('detailed_destemmings.update') ? 'detailed_destemmings' : 'detailed_destemming';
        $tieneCatalogo  = $clasesCatalogo instanceof \Illuminate\Support\Collection && $clasesCatalogo->count() > 0;
        $valorActualClase = old('class', $registro?->class ?? '');
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Despalillo Detallado
                    </h1>
                </div>

                <a href="{{ route($routePrefix . '.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            @if (!empty($registro?->id))
                <form action="{{ route($routePrefix . '.update', $registro->id) }}" method="POST"
                      class="rounded-3xl border shadow-sm overflow-hidden"
                      style="background-color: #F6EBCB; border-color: #D4C392;">
                    @csrf
                    @method('PUT')

                    <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                         style="background-color: #2d5743; border-color: #234434;">
                        <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                            Actualización de detalle · #{{ $registro->id }}
                        </span>
                        <span class="text-xs font-medium text-white">
                            DESPANIC S.A.
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 space-y-5">
                        <div>
                            <label for="destemming_delivery_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Entrega base
                            </label>
                            <select id="destemming_delivery_id"
                                    name="destemming_delivery_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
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
                                    <option value="{{ $entrega->id }}" @selected(old('destemming_delivery_id', $registro->destemming_delivery_id) == $entrega->id)>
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

                        <div>
                            <label for="class" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Clase de tabaco
                            </label>
                            @if ($tieneCatalogo)
                                <select id="class"
                                        name="class"
                                        required
                                        class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                        style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <option value="">Selecciona una clase de tabaco...</option>
                                    @foreach ($clasesCatalogo as $claseItem)
                                        @php
                                            $textoClase = $claseItem->name ?? $claseItem->nombre ?? $claseItem->description ?? (string) $claseItem;
                                            $valorClase = $claseItem->id ?? $textoClase;
                                        @endphp
                                        <option value="{{ $valorClase }}" @selected((string) $valorActualClase === (string) $valorClase)>
                                            {{ $textoClase }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text"
                                       id="class"
                                       name="class"
                                       list="dp-destemming-classes"
                                       value="{{ $valorActualClase }}"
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
                            @endif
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
                                       value="{{ old('pounds', $registro->pounds ?? 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('pounds')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                            <a href="{{ route($routePrefix . '.index') }}"
                               class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                               style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Actualizar detalle
                            </button>
                        </div>
                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>
