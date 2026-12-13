<x-app-layout>
    @php
        $registro   = $vein_destemming ?? $veinDestemming ?? $vein ?? $item ?? $record ?? null;
        $pilonsList = $pilons ?? collect();

        $fechaValor = old('date_weighing');
        if (!$fechaValor && !empty($registro?->date_weighing)) {
            try {
                $fechaValor = \Carbon\Carbon::parse($registro->date_weighing)->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaValor = $registro->date_weighing;
            }
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Área 03 · Proceso de Despalillo
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Editar Vena de Despalillo
                    </h1>
                </div>

                <a href="{{ route('vein_destemmings.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            @if (!empty($registro?->id))
                <form action="{{ route('vein_destemmings.update', $registro->id) }}" method="POST"
                      class="rounded-3xl border shadow-sm overflow-hidden"
                      style="background-color: #F6EBCB; border-color: #D4C392;">
                    @csrf
                    @method('PUT')

                    <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                         style="background-color: #2d5743; border-color: #234434;">
                        <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                            Actualización de vena · #{{ $registro->id }}
                        </span>
                        <span class="text-xs font-medium text-white">
                            DESPANIC S.A.
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 space-y-5">
                        <div>
                            <label for="pilon_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Pilón de origen
                            </label>
                            <select id="pilon_id"
                                    name="pilon_id"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @foreach ($pilonsList as $pilon)
                                    <option value="{{ $pilon->id }}" @selected(old('pilon_id', $registro->pilon_id) == $pilon->id)>
                                        {{ $pilon->number }} · {{ $pilon->status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilon_id')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_weighing" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Fecha de pesaje
                            </label>
                            <input type="date"
                                   id="date_weighing"
                                   name="date_weighing"
                                   value="{{ $fechaValor }}"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('date_weighing')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="amount_bags" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Cantidad de bolsas
                                </label>
                                <input type="number"
                                       step="1"
                                       min="1"
                                       id="amount_bags"
                                       name="amount_bags"
                                       value="{{ old('amount_bags', $registro->amount_bags ?? 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                       style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                @error('amount_bags')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="total_pounds" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                    Libras totales (Lbs)
                                </label>
                                <div class="relative flex items-center">
                                    <input type="number"
                                           step="0.01"
                                           min="0.1"
                                           id="total_pounds"
                                           name="total_pounds"
                                           value="{{ old('total_pounds', $registro->total_pounds ?? 0) }}"
                                           required
                                           class="w-full px-4 py-2.5 pr-12 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                           style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                    <span class="absolute right-4 text-xs font-bold" style="color: #8A7430;">lb</span>
                                </div>
                                @error('total_pounds')
                                    <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="vein_destemming" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Detalle / Referencia de vena (opcional)
                            </label>
                            <input type="text"
                                   id="vein_destemming"
                                   name="vein_destemming"
                                   value="{{ old('vein_destemming', $registro->vein_destemming ?? '') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('vein_destemming')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-5 border-t flex flex-wrap items-center justify-end gap-3" style="border-color: #D4C392;">
                            <a href="{{ route('vein_destemmings.index') }}"
                               class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                               style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                    style="background-color: #2d5743; color: #F6EBCB;">
                                Actualizar registro
                            </button>
                        </div>
                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>
