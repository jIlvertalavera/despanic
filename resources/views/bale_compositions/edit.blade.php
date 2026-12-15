<x-app-layout>
    @php
        $registro        = $bale_composition ?? $baleComposition ?? $item ?? $record ?? null;
        $pacasList       = $bale_dryings ?? $baleDryings ?? collect();
        $recepcionesList = $drying_receptions ?? $dryingReceptions ?? collect();

        $pacaActual      = (string) old('bale_drying_id', $registro->bale_drying_id ?? '');
        $recepcionActual = (string) old('drying_reception_id', $registro->drying_reception_id ?? '');
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 04 · Secadero y Empaque
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Composición de Paca
                    </h1>
                </div>

                <a href="{{ route('bale_compositions.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('bale_compositions.update', $registro->id) }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf
                @method('PUT')

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Actualización de composición · #{{ $registro->id }}
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-5">
                    @if (View::exists('components.form-errors'))
                        <x-form-errors />
                    @endif

                    <div>
                        <label for="bale_drying_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Paca de destino
                        </label>
                        <select id="bale_drying_id"
                                name="bale_drying_id"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <option value="">-- Seleccione una Paca --</option>
                            @foreach ($pacasList as $paca)
                                <option value="{{ $paca->id }}" @selected($pacaActual === (string) $paca->id)>
                                    Paca: {{ $paca->bale_code ?? ('#' . $paca->id) }} - Peso: {{ number_format((float) ($paca->net_weight ?? 0), 2) }} lbs
                                </option>
                            @endforeach
                        </select>
                        @error('bale_drying_id')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="drying_reception_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Recepción de secado (Origen)
                        </label>
                        <select id="drying_reception_id"
                                name="drying_reception_id"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            <option value="">-- Seleccione Recepción --</option>
                            @foreach ($recepcionesList as $reception)
                                @php
                                    $fechaRec = 'Sin fecha';
                                    if (!empty($reception->date_income)) {
                                        try {
                                            $fechaRec = \Carbon\Carbon::parse($reception->date_income)->format('d/m/Y');
                                        } catch (\Throwable $e) {
                                            $fechaRec = $reception->date_income;
                                        }
                                    }
                                @endphp
                                <option value="{{ $reception->id }}" @selected($recepcionActual === (string) $reception->id)>
                                    Rec #{{ $reception->id }} - Fecha: {{ $fechaRec }}
                                </option>
                            @endforeach
                        </select>
                        @error('drying_reception_id')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="pounds_contributed" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Libras aportadas
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="pounds_contributed"
                                       name="pounds_contributed"
                                       value="{{ old('pounds_contributed', $registro->pounds_contributed ?? 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('pounds_contributed')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="remant" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Remanente (Lbs)
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="remant"
                                       name="remant"
                                       value="{{ old('remant', $registro->remant ?? 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('remant')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('bale_compositions.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Actualizar composición
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
