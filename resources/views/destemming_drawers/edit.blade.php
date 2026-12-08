<x-app-layout>
    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Editar Cajón') }}
                    </h2>
                </div>
                <a href="{{ route('destemming_drawers.index') }}"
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
                        EDICIÓN DE CAJÓN #{{ str_pad($destemming_drawer->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <form action="{{ route('destemming_drawers.update', $destemming_drawer->id) }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                NÚMERO DE CAJÓN
                            </label>
                            <input type="text"
                                   name="number"
                                   id="number"
                                   value="{{ old('number', $destemming_drawer->number) }}"
                                   readonly
                                   class="w-full px-4 py-2.5 text-sm font-bold rounded-xl border cursor-not-allowed focus:outline-none"
                                   style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            @error('number')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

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
                                @foreach ($pilons as $pilon)
                                    <option value="{{ $pilon->id }}" {{ old('pilon_id', $destemming_drawer->pilon_id) == $pilon->id ? 'selected' : '' }}>
                                        {{ $pilon->number ?? ('Pilón #' . $pilon->id) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tobacco_classes_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                CLASE DE TABACO
                            </label>
                            <select name="tobacco_classes_id"
                                    id="tobacco_classes_id"
                                    required
                                    class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona una clase...</option>
                                @foreach ($tobacco_classes as $clase)
                                    <option value="{{ $clase->id }}" {{ old('tobacco_classes_id', $destemming_drawer->tobacco_classes_id) == $clase->id ? 'selected' : '' }}>
                                        {{ $clase->name ?? $clase->class_name ?? $clase->code ?? ('Clase #' . $clase->id) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tobacco_classes_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pounds_tripe" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                LIBRAS DE TRIPA
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       name="pounds_tripe"
                                       id="pounds_tripe"
                                       value="{{ old('pounds_tripe', $destemming_drawer->pounds_tripe) }}"
                                       required
                                       placeholder="0.00"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lbs
                                </span>
                            </div>
                            @error('pounds_tripe')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="collection_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                FECHA DE RECOLECCIÓN
                            </label>
                            <input type="date"
                                   name="collection_date"
                                   id="collection_date"
                                   value="{{ old('collection_date', \Carbon\Carbon::parse($destemming_drawer->collection_date)->format('Y-m-d')) }}"
                                   required
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('collection_date')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('destemming_drawers.index') }}"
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
