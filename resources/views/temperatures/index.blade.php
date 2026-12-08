<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-7xl mx-auto">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · PILONES Y FERMENTACIÓN
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        Control de Temperaturas
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if (Route::has('menu.pilons'))
                        <a href="{{ route('menu.pilons') }}"
                           class="px-4 py-2.5 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                           style="background-color: #FCF8EC; border-color: #C59B27; color: #284B39;">
                            Menú Pilones
                        </a>
                    @endif
                    <a href="{{ route('temperatures.create') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-bold transition hover:opacity-95 shadow-sm"
                       style="background-color: #284B39; color: #FCF8EC;">
                        + Nueva Lectura
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border shadow-sm" style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y text-sm" style="border-color: #DEC994;">
                        <thead style="background-color: #284B39; color: #FCF8EC;">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider">Pilón</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider">Fecha y Hora</th>
                                <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider">Temperatura (°F)</th>
                                <th class="px-5 py-3.5 text-center text-xs font-bold uppercase tracking-wider">Estado Térmico</th>
                                <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: #DEC994;">
                            @forelse ($temperatures as $temp)
                                @php $alerta = (float) $temp->temperature_fahrenheit >= 130; @endphp
                                <tr class="hover:bg-[#F6EBCB] transition">
                                    <td class="px-5 py-3.5 font-extrabold whitespace-nowrap" style="color: #284B39;">
                                        {{ $temp->pilon?->number ?? 'Pilón #' . $temp->pilon_id }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap" style="color: #181A18;">
                                        {{ optional($temp->date_time)->format('d/m/Y H:i') ?? $temp->date_time }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-extrabold whitespace-nowrap"
                                        style="color: {{ $alerta ? '#B91C1C' : '#284B39' }};">
                                        {{ number_format((float) $temp->temperature_fahrenheit, 2) }} °F
                                    </td>
                                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                                              style="{{ $alerta ? 'background-color: #FEE2E2; color: #991B1B;' : 'background-color: #DCFCE7; color: #166534;' }}">
                                            {{ $alerta ? 'Alerta Viraje' : 'Normal' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('temperatures.show', $temp->id) }}"
                                               class="px-3 py-1.5 rounded-lg border text-xs font-bold transition hover:bg-[#EEDCA6]"
                                               style="background-color: #FFFFFF; border-color: #C59B27; color: #284B39;">
                                                Ver
                                            </a>
                                            <a href="{{ route('temperatures.edit', $temp->id) }}"
                                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition hover:opacity-90"
                                               style="background-color: #284B39; color: #FCF8EC;">
                                                Editar
                                            </a>
                                            <form action="{{ route('temperatures.destroy', $temp->id) }}"
                                                  method="POST"
                                                  class="inline form-eliminar"
                                                  data-confirm-title="¿Eliminar esta lectura térmica?"
                                                  data-confirm-text="Se eliminará el registro de {{ number_format((float) $temp->temperature_fahrenheit, 2) }} °F.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition hover:opacity-90"
                                                        style="background-color: #991B1B; color: #FFFFFF;">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm font-medium" style="color: #6B5B28;">
                                        No hay lecturas de temperatura registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($temperatures, 'links'))
                    <div class="px-5 py-3.5 border-t" style="border-color: #DEC994; background-color: #F6EBCB;">
                        {{ $temperatures->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
