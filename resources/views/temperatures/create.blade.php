<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · PILONES Y FERMENTACIÓN
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        Nueva Lectura de Temperatura
                    </h2>
                </div>
                <a href="{{ route('temperatures.index') }}"
                   class="text-sm font-semibold hover:underline"
                   style="color: #284B39;">
                    ← Volver al listado
                </a>
            </div>

            <div class="rounded-3xl border p-6 sm:p-8 shadow-sm" style="background-color: #FCF8EC; border-color: #DEC994;">
                <x-form-errors />

                <form action="{{ route('temperatures.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                Pilón <span class="text-red-600">*</span>
                            </label>
                            <select id="pilon_id"
                                    name="pilon_id"
                                    required
                                    class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona un pilón...</option>
                                @foreach ($pilons as $pilon)
                                    <option value="{{ $pilon->id }}" @selected(old('pilon_id') == $pilon->id)>
                                        {{ $pilon->number }} · Armado: {{ optional($pilon->assembly_date)->format('d/m/Y') ?? $pilon->assembly_date }} ({{ $pilon->status }})
                                    </option>
                                @endforeach
                            </select>
                            <x-field-error name="pilon_id" />
                        </div>

                        <div>
                            <label for="date_time" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                Fecha y Hora de Lectura <span class="text-red-600">*</span>
                            </label>
                            <input type="datetime-local"
                                   id="date_time"
                                   name="date_time"
                                   value="{{ old('date_time', now()->format('Y-m-d\TH:i')) }}"
                                   required
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            <x-field-error name="date_time" />
                        </div>

                        <div>
                            <label for="temperature_fahrenheit" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                Temperatura (°F) <span class="text-red-600">*</span>
                            </label>
                            <input type="number"
                                   id="temperature_fahrenheit"
                                   name="temperature_fahrenheit"
                                   value="{{ old('temperature_fahrenheit') }}"
                                   min="50"
                                   max="180"
                                   step="0.01"
                                   required
                                   placeholder="Ej. 122.50"
                                   class="w-full px-4 py-3 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            <x-field-error name="temperature_fahrenheit" />
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('temperatures.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-sm font-bold transition hover:bg-[#EEDCA6]"
                           style="background-color: #FFFFFF; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                data-loading-text="Guardando lectura..."
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Guardar Temperatura
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
