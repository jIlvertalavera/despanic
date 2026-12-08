<x-app-layout>
    @php
        $clousure = $destemming_clousure ?? $destemming_closure;
    @endphp

    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Editar Cierre de Despalillo') }}
                    </h2>
                </div>
                <a href="{{ route('destemming_closures.index') }}"
                   class="text-sm font-semibold hover:underline transition"
                   style="color: #284B39;">
                    ← Volver a la lista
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
                        EDICIÓN DE CIERRE #{{ str_pad($clousure->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <form action="{{ route('destemming_closures.update', $clousure->id) }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                PILÓN
                            </label>
                            <select id="pilon_id"
                                    name="pilon_id"
                                    class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona un pilón...</option>
                                @foreach ($pilons as $pilon)
                                    <option value="{{ $pilon->id }}" {{ old('pilon_id', $clousure->pilon_id) == $pilon->id ? 'selected' : '' }}>
                                        {{ $pilon->number ?? ('Pilón #' . $pilon->id) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_clousure" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                FECHA DE CIERRE
                            </label>
                            <input type="date"
                                   id="date_clousure"
                                   name="date_clousure"
                                   value="{{ old('date_clousure', \Carbon\Carbon::parse($clousure->date_clousure)->format('Y-m-d')) }}"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('date_clousure')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="peso_gold" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                PESO ORO (LBS)
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       id="peso_gold"
                                       name="peso_gold"
                                       value="{{ old('peso_gold', $clousure->peso_gold) }}"
                                       placeholder="Ej. 1200.50"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lbs
                                </span>
                            </div>
                            @error('peso_gold')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="total_sting" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                TOTAL PICADURA (LBS)
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       id="total_sting"
                                       name="total_sting"
                                       value="{{ old('total_sting', $clousure->total_sting) }}"
                                       placeholder="Ej. 150.00"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lbs
                                </span>
                            </div>
                            @error('total_sting')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="total_vein" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                TOTAL VENA (LBS)
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       id="total_vein"
                                       name="total_vein"
                                       value="{{ old('total_vein', $clousure->total_vein) }}"
                                       placeholder="Ej. 80.25"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lbs
                                </span>
                            </div>
                            @error('total_vein')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('destemming_closures.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Actualizar Cierre
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
