<x-app-layout>
    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Editar Vena de Despalillo') }}
                    </h2>
                </div>
                <a href="{{ route('vein_destemmings.index') }}"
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
                        EDICIÓN DE VENA #{{ str_pad($vein_destemming->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <form action="{{ route('vein_destemmings.update', $vein_destemming->id) }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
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
                                    <option value="{{ $pilon->id }}" {{ old('pilon_id', $vein_destemming->pilon_id) == $pilon->id ? 'selected' : '' }}>
                                        {{ $pilon->number ?? ('Pilón #' . $pilon->id) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_weighing" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                FECHA DE PESAJE
                            </label>
                            <input type="date"
                                   id="date_weighing"
                                   name="date_weighing"
                                   value="{{ old('date_weighing', \Carbon\Carbon::parse($vein_destemming->date_weighing)->format('Y-m-d')) }}"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('date_weighing')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount_bags" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                CANTIDAD DE SACOS
                            </label>
                            <div class="relative">
                                <input type="number"
                                       id="amount_bags"
                                       name="amount_bags"
                                       value="{{ old('amount_bags', $vein_destemming->amount_bags) }}"
                                       placeholder="Ej. 25"
                                       class="w-full px-4 py-2.5 pr-16 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    sacos
                                </span>
                            </div>
                            @error('amount_bags')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="total_pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                LIBRAS TOTALES
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       id="total_pounds"
                                       name="total_pounds"
                                       value="{{ old('total_pounds', $vein_destemming->total_pounds) }}"
                                       placeholder="Ej. 1250.50"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lbs
                                </span>
                            </div>
                            @error('total_pounds')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="vein_destemming" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                DETALLES / TIPO DE VENA (OPCIONAL)
                            </label>
                            <input type="text"
                                   id="vein_destemming"
                                   name="vein_destemming"
                                   value="{{ old('vein_destemming', $vein_destemming->vein_destemming) }}"
                                   placeholder="Información adicional del despalillo"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('vein_destemming')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('vein_destemmings.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Actualizar Registro
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
