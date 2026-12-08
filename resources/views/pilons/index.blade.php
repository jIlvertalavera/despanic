<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-7xl mx-auto">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · PILONES Y FERMENTACIÓN
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #284B39;">
                        Control de Pilones
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if (Route::has('pilons.menu'))
                        <a href="{{ route('pilons.menu') }}"
                           class="px-4 py-2.5 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                           style="background-color: #FCF8EC; border-color: #C59B27; color: #284B39;">
                            Menú Pilones
                        </a>
                    @endif
                    @if (Route::has('reports.pilons.pdf'))
                        <a href="{{ route('reports.pilons.pdf') }}"
                           class="px-4 py-2.5 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                           style="background-color: #FCF8EC; border-color: #C59B27; color: #284B39;">
                            Exportar PDF
                        </a>
                    @endif
                    @if (Route::has('reports.pilons.excel'))
                        <a href="{{ route('reports.pilons.excel') }}"
                           class="px-4 py-2.5 rounded-xl border text-xs font-bold transition hover:bg-[#EEDCA6]"
                           style="background-color: #FCF8EC; border-color: #C59B27; color: #284B39;">
                            Exportar Excel
                        </a>
                    @endif
                    <a href="{{ route('pilons.create') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-bold transition hover:opacity-95 shadow-sm"
                       style="background-color: #284B39; color: #FCF8EC;">
                        + Nuevo Pilón
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border shadow-sm" style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y text-sm" style="border-color: #DEC994;">
                        <thead style="background-color: #284B39; color: #FCF8EC;">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider">Número</th>
                                <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider">Peso (Lbs)</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider">Fecha Armado</th>
                                <th class="px-5 py-3.5 text-center text-xs font-bold uppercase tracking-wider">Estado</th>
                                <th class="px-5 py-3.5 text-center text-xs font-bold uppercase tracking-wider">Trazabilidad</th>
                                <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: #DEC994;">
                            @forelse ($pilons as $pilon)
                                <tr class="hover:bg-[#F6EBCB] transition">
                                    <td class="px-5 py-3.5 font-extrabold whitespace-nowrap" style="color: #284B39;">
                                        {{ $pilon->number }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-semibold whitespace-nowrap" style="color: #181A18;">
                                        {{ number_format((float) $pilon->weight, 2) }} lbs
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap" style="color: #181A18;">
                                        {{ optional($pilon->assembly_date)->format('d/m/Y') ?? $pilon->assembly_date }}
                                    </td>
                                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                        @php
                                            $cerrado = in_array($pilon->status, ['Finalizado', 'Cerrado'], true);
                                        @endphp
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                                              style="{{ $cerrado ? 'background-color: #E5E7EB; color: #374151;' : 'background-color: #DCFCE7; color: #166534;' }}">
                                            {{ $pilon->status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-center text-xs font-semibold whitespace-nowrap" style="color: #6B5B28;">
                                        {{ $pilon->temperatures_count ?? $pilon->temperatures()->count() }} temp ·
                                        {{ $pilon->events_count ?? $pilon->events()->count() }} eventos
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('pilons.show', $pilon->id) }}"
                                               class="px-3 py-1.5 rounded-lg border text-xs font-bold transition hover:bg-[#EEDCA6]"
                                               style="background-color: #FFFFFF; border-color: #C59B27; color: #284B39;">
                                                Ver
                                            </a>
                                            <a href="{{ route('pilons.edit', $pilon->id) }}"
                                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition hover:opacity-90"
                                               style="background-color: #284B39; color: #FCF8EC;">
                                                Editar
                                            </a>
                                            <form action="{{ route('pilons.destroy', $pilon->id) }}"
                                                  method="POST"
                                                  class="inline form-eliminar"
                                                  data-confirm-title="¿Eliminar pilón {{ $pilon->number }}?"
                                                  data-confirm-text="Se verificará que no tenga temperaturas, eventos ni movimientos vinculados.">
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
                                    <td colspan="6" class="px-6 py-10 text-center text-sm font-medium" style="color: #6B5B28;">
                                        No hay pilones registrados todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($pilons, 'links'))
                    <div class="px-5 py-3.5 border-t" style="border-color: #DEC994; background-color: #F6EBCB;">
                        {{ $pilons->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
