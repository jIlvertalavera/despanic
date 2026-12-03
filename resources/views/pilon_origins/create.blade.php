<x-app-layout>
    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · FERMENTACIÓN EN PILONES
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #181A18;">
                        {{ __('Nuevo Origen de Pilón') }}
                    </h2>
                </div>
                <a href="{{ route('pilon_origins.index') }}"
                   class="text-sm font-semibold hover:underline transition"
                   style="color: #181A18;">
                    ← Volver
                </a>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl border p-4 text-sm"
                     style="background-color: #FCF8EC; border-color: #B91C1C; color: #991B1B;">
                    <p class="font-bold mb-1">Revisa los campos del formulario:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl border shadow-sm"
                 style="background-color: #FCF8EC; border-color: #DEC994;">

                <div class="px-7 py-4 flex items-center justify-between"
                     style="background-color: #284B39; color: #FCF8EC;">
                    <span class="text-xs font-bold uppercase tracking-widest">
                        REGISTRO DE ORIGEN DE PILÓN
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <form action="{{ route('pilon_origins.store') }}" method="POST" class="p-7 sm:p-8 space-y-6">
                    @csrf

                    <input type="hidden"
                           name="lots_reception_id"
                           id="lots_reception_id_sync"
                           value="{{ old('lots_reception_id', old('lot_reception_id')) }}">
                    <input type="hidden"
                           name="pounds"
                           id="pounds_sync"
                           value="{{ old('pounds', old('pounds_contributed')) }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #181A18;">
                                PILÓN DESTINO
                            </label>
                            <select name="pilon_id"
                                    id="pilon_id"
                                    required
                                    class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona un pilón...</option>
                                @foreach ($pilons ?? [] as $pilon)
                                    <option value="{{ $pilon->id }}" {{ old('pilon_id') == $pilon->id ? 'selected' : '' }}>
                                        {{ $pilon->number ?? ('Pilón #' . $pilon->id) }} — {{ number_format((float) ($pilon->weight ?? 0), 2) }} Lbs
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="lot_reception_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #181A18;">
                                LOTE DE RECEPCIÓN
                            </label>
                            <select name="lot_reception_id"
                                    id="lot_reception_id"
                                    required
                                    onchange="document.getElementById('lots_reception_id_sync').value = this.value;"
                                    class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona un lote...</option>
                                @foreach ($lotsReceptions ?? ($lots_receptions ?? []) as $lote)
                                    @php
                                        $etiquetaLote = $lote->lot_number ?? $lote->code ?? ('Lote #' . str_pad($lote->id, 2, '0', STR_PAD_LEFT));
                                    @endphp
                                    <option value="{{ $lote->id }}" {{ old('lot_reception_id', old('lots_reception_id')) == $lote->id ? 'selected' : '' }}>
                                        {{ $etiquetaLote }} @if(!empty($lote->producer)) · {{ $lote->producer }} @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('lot_reception_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                            @error('lots_reception_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="pounds_contributed" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #181A18;">
                            LIBRAS APORTADAS
                        </label>
                        <div class="relative">
                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   name="pounds_contributed"
                                   id="pounds_contributed"
                                   value="{{ old('pounds_contributed', old('pounds')) }}"
                                   required
                                   oninput="document.getElementById('pounds_sync').value = this.value;"
                                   placeholder="0.00"
                                   class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            <span class="absolute inset-y-0 right-4 flex items-center text-xs font-semibold" style="color: #8A7430;">
                                lb
                            </span>
                        </div>
                        @error('pounds_contributed')
                            <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                        @enderror
                        @error('pounds')
                            <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('pilon_origins.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #F5E9C6; border-color: #DEC994; color: #181A18;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Guardar Origen
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        const selectLote = document.getElementById('lot_reception_id');
        const syncLote = document.getElementById('lots_reception_id_sync');
        if (selectLote && syncLote && selectLote.value) {
            syncLote.value = selectLote.value;
        }
    </script>
</x-app-layout>
