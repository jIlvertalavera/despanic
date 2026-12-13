<x-app-layout>
    @php
        $registro    = $drying_reception ?? $dryingReception ?? $reception ?? $item ?? $record ?? null;
        $cierresList = $destemming_closures ?? $destemming_clousures ?? $destemmingClosures ?? $closures ?? collect();

        $fechaValor = old('date_income');
        if (!$fechaValor && !empty($registro?->date_income)) {
            try {
                $fechaValor = \Carbon\Carbon::parse($registro->date_income)->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaValor = $registro->date_income;
            }
        }

        $estadoActual   = old('status', $registro?->status ?? 'En Proceso');
        $opcionesEstado = ['En Proceso', 'En Horno', 'Finalizado'];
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
                        Editar Recepción de Secadero
                    </h1>
                </div>

                <a href="{{ route('drying_receptions.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            @if (!empty($registro?->id))
                <form action="{{ route('drying_receptions.update', $registro->id) }}" method="POST"
                      class="rounded-3xl border shadow-sm overflow-hidden"
                      style="background-color: #F6EBCB; border-color: #D4C392;">
                    @csrf
                    @method('PUT')

                    <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                         style="background-color: #2d5743; border-color: #234434;">
                        <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                            Actualización de recepción · #{{ $registro->id }}
                        </span>
                        <span class="text-xs font-medium text-white">
                            DESPANIC S.A.
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 space-y-5">
                        <div>
                            <label for="destemming_clousure_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Cierre de despalillo base
                            </label>
                            <select id="destemming_clousure_id"
                                    name="destemming_clousure_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @foreach ($cierresList as $cierre)
                                    @php
                                        $pilonLabel = $cierre->pilon?->number ?? ('Pilón #' . $cierre->pilon_id);
                                    @endphp
                                    <option value="{{ $cierre->id }}" @selected(old('destemming_clousure_id', $registro->destemming_clousure_id) == $cierre->id)>
                                        Cierre #{{ str_pad((string) $cierre->id, 3, '0', STR_PAD_LEFT) }}
                                        · {{ $pilonLabel }}
                                        · Gold {{ number_format((float) ($cierre->peso_gold ?? 0), 2) }} lbs
                                    </option>
                                @endforeach
                            </select>
                            @error('destemming_clousure_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_income" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Fecha de ingreso
                            </label>
                            <input type="date"
                                   id="date_income"
                                   name="date_income"
                                   value="{{ $fechaValor }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('date_income')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="weigth_gold" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Peso Gold (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="weigth_gold"
                                           name="weigth_gold"
                                           value="{{ old('weigth_gold', $registro->weigth_gold ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('weigth_gold')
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
                            <a href="{{ route('drying_receptions.index') }}"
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
            @endif

        </div>
    </div>
</x-app-layout>
