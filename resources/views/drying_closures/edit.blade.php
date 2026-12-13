<x-app-layout>
    @php
        $registro        = $drying_closure ?? $drying_clousure ?? $dryingClosure ?? $closure ?? $item ?? $record ?? null;
        $recepcionesList = $drying_receptions ?? $dryingReceptions ?? $receptions ?? collect();
        $routePrefix     = Route::has('drying_closures.update') ? 'drying_closures' : 'drying_clousures';

        $parseFecha = function ($field) use ($registro) {
            $old = old($field);
            if ($old) return $old;
            if (!empty($registro?->{$field})) {
                try {
                    return \Carbon\Carbon::parse($registro->{$field})->format('Y-m-d');
                } catch (\Throwable $e) {
                    return $registro->{$field};
                }
            }
            return '';
        };

        $estadoActual   = old('final_status', $registro?->final_status ?? 'Cerrado');
        $opcionesEstado = ['Cerrado', 'Finalizado', 'Pendiente'];
        if ($estadoActual && !in_array($estadoActual, $opcionesEstado, true)) {
            array_unshift($opcionesEstado, $estadoActual);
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
                        Editar Cierre de Secadero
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
                            Actualización de cierre · #{{ $registro->id }}
                        </span>
                        <span class="text-xs font-medium text-white">
                            DESPANIC S.A.
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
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
                                        </option>
                                    @endforeach
                                </select>
                                @error('drying_reception_id')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="final_status" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Estado final
                                </label>
                                <select id="final_status"
                                        name="final_status"
                                        required
                                        class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                        style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    @foreach ($opcionesEstado as $opcion)
                                        <option value="{{ $opcion }}" @selected($estadoActual === $opcion)>
                                            {{ $opcion }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('final_status')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="extended_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Fecha de tendido / extensión
                                </label>
                                <input type="date"
                                       id="extended_date"
                                       name="extended_date"
                                       value="{{ $parseFecha('extended_date') }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('extended_date')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="pickup_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Fecha de recolección
                                </label>
                                <input type="date"
                                       id="pickup_date"
                                       name="pickup_date"
                                       value="{{ $parseFecha('pickup_date') }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('pickup_date')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_cloused" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Fecha de cierre
                                </label>
                                <input type="date"
                                       id="date_cloused"
                                       name="date_cloused"
                                       value="{{ $parseFecha('date_cloused') }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('date_cloused')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="hours_total" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Horas totales
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.5"
                                           min="0"
                                           id="hours_total"
                                           name="hours_total"
                                           value="{{ old('hours_total', $registro->hours_total ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">hrs</span>
                                </div>
                                @error('hours_total')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="weight_gold" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Peso Gold (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="weight_gold"
                                           name="weight_gold"
                                           value="{{ old('weight_gold', $registro->weight_gold ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('weight_gold')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="weight_damp" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Peso Húmedo (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="weight_damp"
                                           name="weight_damp"
                                           value="{{ old('weight_damp', $registro->weight_damp ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('weight_damp')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="weight_dry" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Peso Seco (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="weight_dry"
                                           name="weight_dry"
                                           value="{{ old('weight_dry', $registro->weight_dry ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('weight_dry')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="loss_humedity" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Pérdida de humedad (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="loss_humedity"
                                           name="loss_humedity"
                                           value="{{ old('loss_humedity', $registro->loss_humedity ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('loss_humedity')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="percentage_loss" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Porcentaje de pérdida (%)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           max="100"
                                           id="percentage_loss"
                                           name="percentage_loss"
                                           value="{{ old('percentage_loss', $registro->percentage_loss ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">%</span>
                                </div>
                                @error('percentage_loss')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="bales_total" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Total de pacas
                                </label>
                                <input type="number"
                                       step="1"
                                       min="0"
                                       id="bales_total"
                                       name="bales_total"
                                       value="{{ old('bales_total', $registro->bales_total ?? 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('bales_total')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="weight_remnant" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Peso remanente (Lbs)
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="weight_remnant"
                                       name="weight_remnant"
                                       value="{{ old('weight_remnant', $registro->weight_remnant ?? 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('weight_remnant')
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
                                Actualizar cierre
                            </button>
                        </div>
                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>
