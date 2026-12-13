<x-app-layout>
    @php
        $registro        = $exit_drying ?? $exitDrying ?? $exit ?? $item ?? $record ?? null;
        $recepcionesList = $drying_receptions ?? $dryingReceptions ?? $receptions ?? collect();
        $clasesList      = $tobacco_classes ?? $tobaccoClasses ?? $classes ?? collect();
        $routePrefix     = Route::has('exit_dryings.update') ? 'exit_dryings' : 'exit_drying';

        $fechaValor = old('pickup_date');
        if (!$fechaValor && !empty($registro?->pickup_date)) {
            try {
                $fechaValor = \Carbon\Carbon::parse($registro->pickup_date)->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaValor = $registro->pickup_date;
            }
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 04 · Proceso de Secadero
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Salida de Secadero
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
                            Actualización de salida · #{{ $registro->id }}
                        </span>
                        <span class="text-xs font-medium text-white">
                            DESPANIC S.A.
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 space-y-5">
                        <div>
                            <label for="drying_reception_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Recepción de secadero
                            </label>
                            <select id="drying_reception_id"
                                    name="drying_reception_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @foreach ($recepcionesList as $rec)
                                    <option value="{{ $rec->id }}" @selected(old('drying_reception_id', $registro->drying_reception_id) == $rec->id)>
                                        Recepción #{{ str_pad((string) $rec->id, 3, '0', STR_PAD_LEFT) }}
                                        · Húmedo {{ number_format((float) ($rec->weight_damp ?? 0), 2) }} lbs
                                        · {{ $rec->status ?? 'En Proceso' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('drying_reception_id')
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
                                @foreach ($clasesList as $clase)
                                    <option value="{{ $clase->id }}" @selected(old('tobacco_classes_id', $registro->tobacco_classes_id) == $clase->id)>
                                        {{ $clase->name ?? $clase->nombre ?? $clase->description }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tobacco_classes_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="humedity_weight_entry" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Peso húmedo de entrada (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="humedity_weight_entry"
                                           name="humedity_weight_entry"
                                           value="{{ old('humedity_weight_entry', $registro->humedity_weight_entry ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('humedity_weight_entry')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="weight_dry_exit" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Peso seco de salida (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="weight_dry_exit"
                                           name="weight_dry_exit"
                                           value="{{ old('weight_dry_exit', $registro->weight_dry_exit ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('weight_dry_exit')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="quantity_bale" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Cantidad de pacas
                                </label>
                                <input type="number"
                                       step="1"
                                       min="0"
                                       id="quantity_bale"
                                       name="quantity_bale"
                                       value="{{ old('quantity_bale', $registro->quantity_bale ?? 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('quantity_bale')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="remnat_weight" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Peso remanente (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="remnat_weight"
                                           name="remnat_weight"
                                           value="{{ old('remnat_weight', $registro->remnat_weight ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('remnat_weight')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="pickup_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Fecha de recolección
                            </label>
                            <input type="date"
                                   id="pickup_date"
                                   name="pickup_date"
                                   value="{{ $fechaValor }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('pickup_date')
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
                                Actualizar salida
                            </button>
                        </div>
                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>
