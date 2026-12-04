<x-app-layout>
    @php
    $entregasBase = $destemming_deliverys ?? $destemming_deliveries ?? $destemmingDeliveries ?? $deliveries ?? collect();
    if (empty($entregasBase) || (is_object($entregasBase) && $entregasBase->isEmpty())) {
        $entregasBase = \Illuminate\Support\Facades\Schema::hasTable('destemming_deliveries')
            ? \Illuminate\Support\Facades\DB::table('destemming_deliveries')->orderByDesc('id')->get()
            : collect();
    }

    $clasesTabaco = $tobacco_classes ?? $tobaccoClasses ?? $classes ?? collect();
    if (empty($clasesTabaco) || (is_object($clasesTabaco) && $clasesTabaco->isEmpty())) {
        $clasesTabaco = \Illuminate\Support\Facades\Schema::hasTable('tobacco_classes')
            ? \Illuminate\Support\Facades\DB::table('tobacco_classes')->orderBy('id')->get()
            : collect();
    }
@endphp

    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Nuevo Registro Detallado') }}
                    </h2>
                </div>
                <a href="{{ route('detailed_destemmings.index') }}"
                   class="text-sm font-semibold hover:underline transition"
                   style="color: #284B39;">
                    ← Volver
                </a>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl border p-4 text-sm"
                     style="background-color: #FCF8EC; border-color: #B91C1C; color: #991B1B;">
                    <p class="font-bold mb-1">Revisa los campos del formulario:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl border shadow-sm"
                 style="background-color: #F8F0D8; border-color: #DEC994;">

                <div class="px-7 py-4 flex items-center justify-between"
                     style="background-color: #284B39; color: #F6EBCB;">
                    <span class="text-xs font-bold uppercase tracking-widest">
                        REGISTRO DE DESPALILLO DETALLADO
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <form action="{{ route('detailed_destemmings.store') }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="registration_date" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                FECHA DE REGISTRO
                            </label>
                            <input type="date"
                                   name="registration_date"
                                   id="registration_date"
                                   value="{{ old('registration_date', now()->format('Y-m-d')) }}"
                                   required
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('registration_date')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="destemming_delivery_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                ENTREGA BASE
                            </label>
                            <select name="destemming_delivery_id"
                                    id="destemming_delivery_id"
                                    required
                                    class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona una entrega...</option>
                                @foreach ($entregasBase as $ent)
                                    <option value="{{ $ent->id }}" {{ old('destemming_delivery_id') == $ent->id ? 'selected' : '' }}>
                                        Entrega #{{ $ent->id }}{{ !empty($ent->delivery_date) ? ' (' . \Carbon\Carbon::parse($ent->delivery_date)->format('d/m/Y') . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('destemming_delivery_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tobacco_classes_id" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                CLASE DE TABACO
                            </label>
                            <select name="tobacco_classes_id"
                                    id="tobacco_classes_id"
                                    required
                                    class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                    style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <option value="">Selecciona una clase...</option>
                                @foreach ($clasesTabaco as $clase)
                                    <option value="{{ $clase->id }}" {{ old('tobacco_classes_id') == $clase->id ? 'selected' : '' }}>
                                        {{ $clase->name ?? $clase->class_name ?? $clase->code ?? ('Clase #' . $clase->id) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tobacco_classes_id')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="detailed_week" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                SEMANA
                            </label>
                            <input type="text"
                                   name="detailed_week"
                                   id="detailed_week"
                                   value="{{ old('detailed_week') }}"
                                   placeholder="Ej. Semana 48"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('detailed_week')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="days" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                DÍAS
                            </label>
                            <div class="relative">
                                <input type="number"
                                       name="days"
                                       id="days"
                                       value="{{ old('days') }}"
                                       required
                                       placeholder="0"
                                       class="w-full px-4 py-2.5 pr-16 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    días
                                </span>
                            </div>
                            @error('days')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pounds_tripe" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                LIBRAS TRIPA
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       name="pounds_tripe"
                                       id="pounds_tripe"
                                       value="{{ old('pounds_tripe') }}"
                                       required
                                       placeholder="0.00"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lb
                                </span>
                            </div>
                            @error('pounds_tripe')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="pounds_sting" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                LIBRAS PICADURA
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       name="pounds_sting"
                                       id="pounds_sting"
                                       value="{{ old('pounds_sting') }}"
                                       required
                                       placeholder="0.00"
                                       class="w-full px-4 py-2.5 pr-12 text-sm rounded-xl border focus:outline-none transition"
                                       style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                                <span class="absolute inset-y-0 right-4 flex items-center text-xs font-bold" style="color: #8A7430;">
                                    lb
                                </span>
                            </div>
                            @error('pounds_sting')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('detailed_destemmings.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
