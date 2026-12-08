<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        ÁREA 02 · FERMENTACIÓN EN PILONES
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Editar Pilón') }}
                    </h2>
                </div>
                <a href="{{ route('pilons.index') }}"
                   class="text-sm font-semibold hover:underline pt-2"
                   style="color: #284B39;">
                    ← Volver al listado
                </a>
            </div>

            <x-form-errors />

            <div class="overflow-hidden rounded-3xl shadow-md border" style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="px-7 py-4 flex items-center justify-between" style="background-color: #284B39;">
                    <span class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                        ACTUALIZACIÓN DE PILÓN #{{ str_pad($pilon->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest text-white/90">DESPANIC S.A.</span>
                </div>

                <form action="{{ route('pilons.update', $pilon->id) }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                NÚMERO DEL PILÓN <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   name="number"
                                   id="number"
                                   value="{{ old('number', $pilon->number) }}"
                                   required
                                   placeholder="Ej. P-001"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('number') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                   style="background-color: #FFFFFF; color: #181A18;">
                            @error('number')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="weight" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                PESO (LBS) <span class="text-red-600">*</span>
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0.01"
                                       name="weight"
                                       id="weight"
                                       value="{{ old('weight', $pilon->weight) }}"
                                       required
                                       placeholder="Ej. 4500.00"
                                       class="w-full pl-4 pr-10 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('weight') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                       style="background-color: #FFFFFF; color: #181A18;">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('weight')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="assembly_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                FECHA DE ARMADO <span class="text-red-600">*</span>
                            </label>
                            <input type="date"
                                   name="assembly_date"
                                   id="assembly_date"
                                   value="{{ old('assembly_date', $pilon->assembly_date ? \Carbon\Carbon::parse($pilon->assembly_date)->format('Y-m-d') : '') }}"
                                   required
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('assembly_date') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                   style="background-color: #FFFFFF; color: #181A18;">
                            @error('assembly_date')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                ESTADO DEL PILÓN <span class="text-red-600">*</span>
                            </label>
                            <select name="status"
                                    id="status"
                                    required
                                    class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition {{ $errors->has('status') ? 'border-red-600' : 'border-[#DEC994]' }}"
                                    style="background-color: #FFFFFF; color: #181A18;">
                                <option value="En Proceso" {{ old('status', $pilon->status) === 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                                <option value="Activo" {{ old('status', $pilon->status) === 'Activo' ? 'selected' : '' }}>Activo</option>
                                <option value="Cerrado" {{ old('status', $pilon->status) === 'Cerrado' ? 'selected' : '' }}>Cerrado</option>
                            </select>
                            @error('status')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('pilons.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Actualizar Pilón
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
