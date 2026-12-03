<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-6xl mx-auto space-y-6">

            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        ÁREA 02 · FERMENTACIÓN EN PILONES
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #2d5743;">
                        {{ __('Editar Pilón') }}
                    </h2>
                </div>
                <a href="{{ route('pilons.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold border transition hover:opacity-90 shadow-sm"
                   style="background-color: #F6EBCB; border-color: #C59B27; color: #2d5743;">
                    ← Volver al inicio de la tabla
                </a>
            </div>

            <div class="overflow-hidden rounded-3xl shadow-md" style="background-color: #F6EBCB;">

                <div class="px-7 py-4 flex items-center justify-between" style="background-color: #2d5743;">
                    <span class="text-xs font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                        ACTUALIZACIÓN DE PILÓN #{{ str_pad($pilon->id, 2, '0', STR_PAD_LEFT) }}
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

                <form action="{{ route('pilons.update', $pilon->id) }}" method="POST" class="p-7 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pilon_number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                NÚMERO DEL PILÓN
                            </label>
                            <input type="text"
                                   name="pilon_number"
                                   id="pilon_number"
                                   value="{{ old('pilon_number', $pilon->pilon_number) }}"
                                   required
                                   placeholder="Ej. P-001"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                            @error('pilon_number')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="weight" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                PESO (LBS)
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="weight"
                                       id="weight"
                                       value="{{ old('weight', $pilon->weight) }}"
                                       required
                                       placeholder="Ej. 4500.00"
                                       class="w-full pl-4 pr-10 py-3 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold" style="color: #8A7430;">
                                    lb
                                </span>
                            </div>
                            @error('weight')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="assembly_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                FECHA DE ARMADO
                            </label>
                            <input type="date"
                                   name="assembly_date"
                                   id="assembly_date"
                                   value="{{ old('assembly_date', $pilon->assembly_date) }}"
                                   required
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                            @error('assembly_date')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                ESTADO DEL PILÓN
                            </label>
                            <select name="status"
                                    id="status"
                                    required
                                    class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #D4C392; color: #2d5743;">
                                <option value="En Proceso" {{ old('status', $pilon->status) == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                                <option value="Activo" {{ old('status', $pilon->status) == 'Activo' ? 'selected' : '' }}>Activo</option>
                                <option value="Cerrado" {{ old('status', $pilon->status) == 'Cerrado' ? 'selected' : '' }}>Cerrado</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 mt-2 border-t flex items-center justify-end gap-3" style="border-color: #DFCFA3;">
                        <a href="{{ route('pilons.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Actualizar Pilón
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
