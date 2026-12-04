<x-app-layout>
    @php
        $clase = $tobaccoClass ?? $tobacco_class ?? $class ?? null;
    @endphp

    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        {{ __('Editar Clase de Tabaco') }}
                    </h2>
                </div>
                <a href="{{ route('tobacco_classes.index') }}"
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
                        EDICIÓN DE CLASE #{{ str_pad($clase->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-90">
                        DESPANIC S.A.
                    </span>
                </div>

                <form action="{{ route('tobacco_classes.update', $clase) }}" method="POST" novalidate class="p-7 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="code" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                CÓDIGO
                            </label>
                            <input type="text"
                                   name="code"
                                   id="code"
                                   value="{{ old('code', $clase->code) }}"
                                   required
                                   placeholder="Ej. SEC-01"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('code')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                NOMBRE
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $clase->name) }}"
                                   required
                                   placeholder="Ej. Seco Habano"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('name')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="type" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                TIPO
                            </label>
                            <input type="text"
                                   name="type"
                                   id="type"
                                   value="{{ old('type', $clase->type) }}"
                                   required
                                   placeholder="Ej. Seco, Viso, Ligero"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('type')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="quality_status" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                CALIDAD
                            </label>
                            <input type="text"
                                   name="quality_status"
                                   id="quality_status"
                                   value="{{ old('quality_status', $clase->quality_status) }}"
                                   required
                                   placeholder="Ej. Primera, Segunda, Exportación"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('quality_status')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="size" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #284B39;">
                                TAMAÑO
                            </label>
                            <input type="text"
                                   name="size"
                                   id="size"
                                   value="{{ old('size', $clase->size) }}"
                                   required
                                   placeholder="Ej. Grande, Mediano, Pequeño"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border focus:outline-none transition"
                                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
                            @error('size')
                                <p class="mt-1.5 text-xs font-semibold" style="color: #B91C1C;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #DEC994;">
                        <a href="{{ route('tobacco_classes.index') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold border transition hover:opacity-90"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #284B39;">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
