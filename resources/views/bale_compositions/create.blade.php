<x-app-layout>
    @php
        $pacasList   = $bale_packagings ?? $balePackagings ?? $packagings ?? $bales ?? collect();
        $clasesList  = $tobacco_classes ?? $tobaccoClasses ?? $classes ?? collect();
        $routePrefix = collect(['bale_compositions', 'bale_composition', 'bale-compositions'])
            ->first(fn ($p) => Route::has($p . '.store')) ?? 'bale_compositions';
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área de Empaque · Control de Pacas
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Nueva Composición de Paca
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
                        Registro de composición por paca
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    @if (View::exists('components.form-errors'))
                        <x-form-errors />
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="bale_packaging_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Paca de empaque
                            </label>
                            <select id="bale_packaging_id"
                                    name="bale_packaging_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <option value="">Selecciona una paca...</option>
                                @foreach ($pacasList as $paca)
                                    <option value="{{ $paca->id }}" @selected(old('bale_packaging_id') == $paca->id)>
                                        {{ $paca->bale_number ?? ('PAC-' . str_pad((string) $paca->id, 3, '0', STR_PAD_LEFT)) }}
                                        @if (!empty($paca->class_name))
                                            · {{ $paca->class_name }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('bale_packaging_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="class_name" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Clase de tabaco
                            </label>
                            @if ($clasesList->count() > 0)
                                <select id="class_name"
                                        name="class_name"
                                        required
                                        class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                        style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <option value="">Selecciona una clase...</option>
                                    @foreach ($clasesList as $clase)
                                        @php $nombreClase = $clase->name ?? $clase->nombre ?? $clase->description; @endphp
                                        <option value="{{ $nombreClase }}" @selected(old('class_name') === $nombreClase)>
                                            {{ $nombreClase }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text"
                                       id="class_name"
                                       name="class_name"
                                       value="{{ old('class_name') }}"
                                       placeholder="Ej. Viso, Ligero, Seco o Capa"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @endif
                            @error('class_name')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Peso / Libras
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="pounds"
                                       name="pounds"
                                       value="{{ old('pounds') }}"
                                       placeholder="0.00"
                                       required
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                            </div>
                            @error('pounds')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="percentage" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Proporción (%)
                            </label>
                            <div class="relative flex items-center">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       id="percentage"
                                       name="percentage"
                                       value="{{ old('percentage') }}"
                                       placeholder="0.00"
                                       class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">%</span>
                            </div>
                            @error('percentage')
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
                                  placeholder="Notas sobre la mezcla o distribución dentro de la paca..."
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
