<x-app-layout>
    @php
        $registro = $bale_packaging ?? $balePackaging ?? $packaging ?? $bale ?? $item ?? $record ?? null;

        $fechaValor = old('packing_date');
        if (!$fechaValor && !empty($registro?->packing_date)) {
            try {
                $fechaValor = \Carbon\Carbon::parse($registro->packing_date)->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaValor = $registro->packing_date;
            }
        }

        $estadoActual   = old('status_bale', $registro?->status_bale ?? 'En Proceso');
        $opcionesEstado = ['En Proceso', 'Empacada', 'Cerrada', 'Almacenada'];
        if ($estadoActual && !in_array($estadoActual, $opcionesEstado, true)) {
            array_unshift($opcionesEstado, $estadoActual);
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área de Empaque · Control de Pacas
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Paca
                    </h1>
                </div>

                <a href="{{ route('bale_packagings.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            @if (!empty($registro?->id))
                <form action="{{ route('bale_packagings.update', $registro->id) }}" method="POST"
                      class="rounded-3xl border shadow-sm overflow-hidden"
                      style="background-color: #F6EBCB; border-color: #D4C392;">
                    @csrf
                    @method('PUT')

                    <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                         style="background-color: #2d5743; border-color: #234434;">
                        <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                            Actualización de paca · #{{ $registro->id }}
                        </span>
                        <span class="text-xs font-medium text-white">
                            DESPANIC S.A.
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 space-y-5">
                        @if (View::exists('components.form-errors'))
                            <x-form-errors />
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="bale_number" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Número de paca
                                </label>
                                <input type="text"
                                       id="bale_number"
                                       name="bale_number"
                                       value="{{ old('bale_number', $registro->bale_number ?? '') }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('bale_number')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="packing_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Fecha de empaque
                                </label>
                                <input type="date"
                                       id="packing_date"
                                       name="packing_date"
                                       value="{{ $fechaValor }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('packing_date')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="class_name" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Clase de tabaco
                                </label>
                                <input type="text"
                                       id="class_name"
                                       name="class_name"
                                       value="{{ old('class_name', $registro->class_name ?? '') }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('class_name')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="provenance" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Procedencia
                                </label>
                                <input type="text"
                                       id="provenance"
                                       name="provenance"
                                       value="{{ old('provenance', $registro->provenance ?? '') }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('provenance')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="status_bale" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Estado de la paca
                            </label>
                            <select id="status_bale"
                                    name="status_bale"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @foreach ($opcionesEstado as $opcion)
                                    <option value="{{ $opcion }}" @selected($estadoActual === $opcion)>
                                        {{ $opcion }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status_bale')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                            <a href="{{ route('bale_packagings.index') }}"
                               class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                               style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Actualizar paca
                            </button>
                        </div>
                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>
