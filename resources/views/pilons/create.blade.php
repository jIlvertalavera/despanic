<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · PILONES Y FERMENTACIÓN
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        Nuevo Pilón
                    </h2>
                </div>
                <a href="{{ route('pilons.index') }}"
                   class="text-sm font-semibold hover:underline"
                   style="color: #284B39;">
                    ← Volver al listado
                </a>
            </div>

            <div class="rounded-3xl border p-6 sm:p-8 shadow-sm" style="background-color: #FCF8EC; border-color: #DEC994;">
                <x-form-errors />

                <form action="{{ route('pilons.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                Número / Código de Pilón <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   id="number"
                                   name="number"
                                   value="{{ old('number') }}"
                                   maxlength="50"
                                   required
                                   placeholder="Ej. PIL-2026-06"
                                   class="w-full px-4 py-3 text-sm uppercase rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            <x-field-error name="number" />
                        </div>

                        <div>
                            <label for="weight" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                Peso Total Armado (Lbs) <span class="text-red-600">*</span>
                            </label>
                            <input type="number"
                                   id="weight"
                                   name="weight"
                                   value="{{ old('weight') }}"
                                   min="10"
                                   max="99999999.99"
                                   step="0.01"
                                   required
                                   placeholder="Ej. 2450.50"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            <x-field-error name="weight" />
                        </div>

                        <div>
                            <label for="assembly_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                Fecha de Armado <span class="text-red-600">*</span>
                            </label>
                            <input type="date"
                                   id="assembly_date"
                                   name="assembly_date"
                                   value="{{ old('assembly_date', date('Y-m-d')) }}"
                                   required
                                   data-max-today
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            <x-field-error name="assembly_date" />
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                Estado <span class="text-red-600">*</span>
                            </label>
                            <select id="status"
                                    name="status"
                                    required
                                    class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                @foreach (['En Proceso', 'En Fermentación', 'Finalizado', 'Cerrado'] as $estado)
                                    <option value="{{ $estado }}" @selected(old('status', 'En Proceso') === $estado)>
                                        {{ $estado }}
                                    </option>
                                @endforeach
                            </select>
                            <x-field-error name="status" />
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('pilons.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-sm font-bold transition hover:bg-[#EEDCA6]"
                           style="background-color: #FFFFFF; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                data-loading-text="Guardando pilón..."
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Guardar Pilón
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
