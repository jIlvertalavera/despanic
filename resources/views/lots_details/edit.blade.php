<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-6xl mx-auto space-y-6">

            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        ÁREA 01 · RECEPCIÓN DE MATERIA PRIMA
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #2d5743;">
                        {{ __('Editar Detalle de Lote') }}
                    </h2>
                </div>
                <a href="{{ route('lots_details.index') }}"
                   class="text-sm font-semibold hover:underline transition pt-2"
                   style="color: #3A5A40;">
                    ← Volver
                </a>
            </div>

            <div class="overflow-hidden rounded-3xl shadow-md" style="background-color: #F6EBCB;">

                <div class="px-7 py-4 flex items-center justify-between" style="background-color: #2d5743;">
                    <span class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                        ACTUALIZACIÓN DE DETALLE #{{ str_pad($lot_detail->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest text-white/90">
                        DESPANIC S.A.
                    </span>
                </div>

                @if ($errors->any())
                    <div class="mx-7 mt-6 rounded-xl border p-4 text-sm"
                         style="background-color: #FEE2E2; border-color: #DC2626; color: #991B1B;">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('lots_details.update', $lot_detail->id) }}" method="POST" class="p-7 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="lots_reception_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                RECEPCIÓN DE LOTE
                            </label>
                            <select name="lots_reception_id"
                                    id="lots_reception_id"
                                    required
                                    class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                                <option value="">Seleccione un lote recibido</option>
                                @foreach ($lots_receptions as $reception)
                                    <option value="{{ $reception->id }}" {{ old('lots_reception_id', $lot_detail->lots_reception_id) == $reception->id ? 'selected' : '' }}>
                                        Lote #{{ str_pad($reception->id, 2, '0', STR_PAD_LEFT) }} — {{ $reception->producer }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lots_reception_id')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cut_number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                NO. DE CORTE
                            </label>
                            <input type="text"
                                   name="cut_number"
                                   id="cut_number"
                                   value="{{ old('cut_number', $lot_detail->cut_number) }}"
                                   required
                                   placeholder="Ej. 1er Corte"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                            @error('cut_number')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                LIBRAS
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="pounds"
                                       id="pounds"
                                       value="{{ old('pounds', $lot_detail->pounds) }}"
                                       required
                                       placeholder="0.00"
                                       class="w-full pl-4 pr-10 py-3 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold" style="color: #8A7430;">
                                    lb
                                </span>
                            </div>
                            @error('pounds')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="quality" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                CALIDAD
                            </label>
                            <input type="text"
                                   name="quality"
                                   id="quality"
                                   value="{{ old('quality', $lot_detail->quality) }}"
                                   required
                                   placeholder="Clasificación o calidad del tabaco"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                            @error('quality')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 mt-2 border-t flex items-center justify-end gap-3" style="border-color: #DFCFA3;">
                        <a href="{{ route('lots_details.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Actualizar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>