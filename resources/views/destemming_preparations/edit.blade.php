<x-app-layout>
    @php
        $prep = $destemmingPreparation ?? $destemming_preparation ?? $preparation;
        $fechaMojadoActual = old(
            'wet_date',
            !empty($prep->wet_date) ? \Carbon\Carbon::parse($prep->wet_date)->format('Y-m-d') : ''
        );
    @endphp

    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Editar Preparación') }}
                    </h2>
                </div>
                <a href="{{ route('destemming_preparations.index') }}"
                   class="text-sm font-semibold hover:underline transition"
                   style="color: #284B39;">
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
                 style="background-color: #F8F0D8; border-color: #DEC994;">

                <div class="px-7 py-4 flex items-center justify-between"
                     style="background-color: #284B39; color: #F6EBCB;">
                    <span class="text-xs font-bold uppercase tracking-widest">
                        EDICIÓN DE PREPARACIÓN #{{ str_pad($prep->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <form action="{{ route('destemming_preparations.update', $prep->id) }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                PILÓN
                            </label>
                            <select name="pilon_id"
                                    id="pilon_id"
                                    required
                                    class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona un pilón...</option>
                                @foreach ($pilons ?? [] as $pilon)
                                    <option value="{{ $pilon->id }}" {{ old('pilon_id', $prep->pilon_id) == $pilon->id ? 'selected' : '' }}>
                                        {{ $pilon->number ?? ('Pilón #' . $pilon->id) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="wet_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                FECHA DE MOJADO
                            </label>
                            <input type="date"
                                   name="wet_date"
                                   id="wet_date"
                                   value="{{ $fechaMojadoActual }}"
                                   required
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('wet_date')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bag_quantity" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                CANTIDAD DE BOLSAS
                            </label>
                            <div class="relative">
                                <input type="number"
                                       name="bag_quantity"
                                       id="bag_quantity"
                                       value="{{ old('bag_quantity', $prep->bag_quantity) }}"
                                       required
                                       placeholder="0"
                                       class="w-full px-4 py-2.5 pr-16 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    bolsas
                                </span>
                            </div>
                            @error('bag_quantity')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pound_entry" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                ENTRADA DE LIBRAS
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       name="pound_entry"
                                       id="pound_entry"
                                       value="{{ old('pound_entry', $prep->pound_entry) }}"
                                       required
                                       placeholder="0.00"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lb
                                </span>
                            </div>
                            @error('pound_entry')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('destemming_preparations.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
