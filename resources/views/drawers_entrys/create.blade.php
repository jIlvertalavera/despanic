<x-app-layout>
    @php
        $recepcionesList = $drying_receptions ?? $dryingReceptions ?? $receptions ?? collect();
        $clasesList      = $tobacco_classes ?? $tobaccoClasses ?? $classes ?? collect();
        $routePrefix     = collect(['drawers_entrys', 'drawers_entries', 'drawer_entries'])
            ->first(fn ($p) => Route::has($p . '.store')) ?? 'drawers_entrys';
        $siguienteNum    = $nextNumber ?? $nextEntryNumber ?? $next_entry_number ?? '';
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 04 · Proceso de Secadero
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Nueva Entrada de Cajón
                    </h1>
                </div>

                <a href="{{ route($routePrefix . '.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route($routePrefix . '.store') }}" method="POST"
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Registro de entrada de cajón a horno
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Número de cajón / entrada
                            </label>
                            <input type="text"
                                   id="number"
                                   name="number"
                                   value="{{ old('number', $siguienteNum) }}"
                                   placeholder="Ej. CAJ-001"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('number')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="drying_reception_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Recepción de secadero
                            </label>
                            <select id="drying_reception_id"
                                    name="drying_reception_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <option value="">Selecciona una recepción...</option>
                                @foreach ($recepcionesList as $rec)
                                    <option value="{{ $rec->id }}" @selected(old('drying_reception_id') == $rec->id)>
                                        Recepción #{{ str_pad((string) $rec->id, 3, '0', STR_PAD_LEFT) }}
                                        · Húmedo {{ number_format((float) ($rec->weight_damp ?? 0), 2) }} lbs
                                        · {{ $rec->status ?? 'En Proceso' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('drying_reception_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tobacco_classes_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Clase de tabaco
                            </label>
                            <select id="tobacco_classes_id"
                                    name="tobacco_classes_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <option value="">Selecciona una clase de tabaco...</option>
                                @foreach ($clasesList as $clase)
                                    <option value="{{ $clase->id }}" @selected(old('tobacco_classes_id') == $clase->id)>
                                        {{ $clase->name ?? $clase->nombre ?? $clase->description }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tobacco_classes_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="weight_humedity" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Peso húmedo (Lbs)
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0.1"
                                       id="weight_humedity"
                                       name="weight_humedity"
                                       value="{{ old('weight_humedity') }}"
                                       placeholder="0.00"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('weight_humedity')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_registration" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Fecha de registro
                            </label>
                            <input type="date"
                                   id="date_registration"
                                   name="date_registration"
                                   value="{{ old('date_registration', date('Y-m-d')) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('date_registration')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="control_oven" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Horno de control
                            </label>
                            <input type="text"
                                   id="control_oven"
                                   name="control_oven"
                                   value="{{ old('control_oven') }}"
                                   placeholder="Ej. Horno 01"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('control_oven')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_cycle" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Fecha de ciclo
                            </label>
                            <input type="date"
                                   id="date_cycle"
                                   name="date_cycle"
                                   value="{{ old('date_cycle', date('Y-m-d')) }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('date_cycle')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="start_time" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Hora de inicio
                            </label>
                            <input type="time"
                                   id="start_time"
                                   name="start_time"
                                   value="{{ old('start_time') }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('start_time')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="scheduled_hours" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Horas programadas
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.5"
                                       min="0.5"
                                       id="scheduled_hours"
                                       name="scheduled_hours"
                                       value="{{ old('scheduled_hours') }}"
                                       placeholder="Ej. 24"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">hrs</span>
                            </div>
                            @error('scheduled_hours')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="average_temperature" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Temperatura promedio (°C)
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.1"
                                       min="0"
                                       id="average_temperature"
                                       name="average_temperature"
                                       value="{{ old('average_temperature') }}"
                                       placeholder="Ej. 45.0"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">°C</span>
                            </div>
                            @error('average_temperature')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="observations" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                            Observaciones (opcional)
                        </label>
                        <textarea id="observations"
                                  name="observations"
                                  rows="3"
                                  placeholder="Notas sobre la carga, humedad o comportamiento del horno..."
                                  class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                  style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">{{ old('observations') }}</textarea>
                        @error('observations')
                            <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route($routePrefix . '.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-sm font-semibold transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Guardar
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
