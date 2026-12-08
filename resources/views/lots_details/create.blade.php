<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        ÁREA 01 · RECEPCIÓN DE MATERIA PRIMA
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Nuevo Detalle de Lote') }}
                    </h2>
                </div>
                <a href="{{ route('lots_details.index') }}"
                   class="text-sm font-semibold hover:underline pt-2"
                   style="color: #284B39;">
                    ← Volver al listado
                </a>
            </div>

            <x-form-errors />

            <div class="overflow-hidden rounded-3xl shadow-md border" style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="px-7 py-4 flex items-center justify-between" style="background-color: #284B39;">
                    <span class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                        REGISTRO DE DETALLE DE LOTE
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest text-white/90">DESPANIC S.A.</span>
                </div>

                <form action="{{ route('lots_details.store') }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="lots_reception_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                RECEPCIÓN DE LOTE <span class="text-red-600">*</span>
                            </label>
                            <select name="lots_reception_id"
                                    id="lots_reception_id"
                                    required
                                    class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('lots_reception_id') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                    style="background-color: #FFFFFF; color: #181A18;">
                                <option value="">Seleccione un lote recibido</option>
                                @foreach ($lots_receptions as $reception)
                                    <option value="{{ $reception->id }}" {{ old('lots_reception_id') == $reception->id ? 'selected' : '' }}>
                                        Lote #{{ str_pad($reception->id, 2, '0', STR_PAD_LEFT) }} — {{ $reception->producer }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lots_reception_id')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cut_number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                NO. DE CORTE <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   name="cut_number"
                                   id="cut_number"
                                   value="{{ old('cut_number') }}"
                                   required
                                   placeholder="Ej. 1er Corte"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('cut_number') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                   style="background-color: #FFFFFF; color: #181A18;">
                            @error('cut_number')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                LIBRAS <span class="text-red-600">*</span>
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0.01"
                                       name="pounds"
                                       id="pounds"
                                       value="{{ old('pounds') }}"
                                       required
                                       placeholder="0.00"
                                       class="w-full pl-4 pr-10 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('pounds') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                       style="background-color: #FFFFFF; color: #181A18;">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('pounds')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="quality" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                CALIDAD <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   name="quality"
                                   id="quality"
                                   value="{{ old('quality') }}"
                                   required
                                   placeholder="Ej. Primera, Segunda, Capa"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('quality') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                   style="background-color: #FFFFFF; color: #181A18;">
                            @error('quality')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('lots_details.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
