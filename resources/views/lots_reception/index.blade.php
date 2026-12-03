<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #F5E9C6;">
        <div class="max-w-7xl mx-auto space-y-6">

            @if (session('success'))
                <div id="notificacionExitoRecepcion"
                     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 backdrop-blur-md"
                     style="background-color: rgba(40, 75, 57, 0.28);"
                     role="alert">

                    <div class="fixed inset-0"
                         onclick="document.getElementById('notificacionExitoRecepcion').style.display='none'"
                         aria-hidden="true"></div>

                    <div class="relative z-10 w-full max-w-md rounded-3xl p-8 text-center shadow-2xl border"
                         style="background-color: #FCF8EC; border-color: #DEC994;">

                        <div class="mx-auto flex justify-center" style="color: #284B39;">
                            <svg class="h-14 w-14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </div>

                        <h3 class="mt-4 text-xl sm:text-2xl font-bold leading-snug" style="color: #181A18;">
                            {{ session('success') }}
                        </h3>

                        <p class="mt-2 text-sm" style="color: #3B5E4B;">
                            El registro ha sido eliminado correctamente del sistema.
                        </p>

                        <div class="mt-6">
                            <button type="button"
                                    onclick="document.getElementById('notificacionExitoRecepcion').style.display='none'"
                                    class="px-7 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                    style="background-color: #284B39; color: #FCF8EC;">
                                Aceptar
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 01 · RECEPCIÓN DE MATERIA PRIMA
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #181A18;">
                        {{ __('Recepción de Lotes') }}
                    </h2>
                </div>
                <a href="{{ route('lots_receptions.create') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold rounded-xl transition hover:opacity-95 shadow-sm"
                   style="background-color: #284B39; color: #FCF8EC;">
                    + Nueva Recepción
                </a>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3">
                <div class="w-full sm:w-72">
                    <input type="text"
                           id="buscarRecepcion"
                           onkeyup="filtrarTablaIndex()"
                           autocomplete="off"
                           placeholder="Buscar recepción..."
                           class="w-full px-4 py-2 text-sm rounded-xl border focus:outline-none transition"
                           style="background-color: #FCF8EC; border-color: #DEC994; color: #181A18;">
                </div>
                <div class="w-full sm:w-32">
                    <select id="filtroOrigen"
                            onchange="filtrarTablaIndex()"
                            class="w-full px-3.5 py-2 text-sm font-medium rounded-xl border focus:outline-none transition"
                            style="background-color: #FCF8EC; border-color: #DEC994; color: #181A18;">
                        <option value="">Filtro</option>
                        @foreach ($lotsReceptions->pluck('origin')->filter()->unique() as $origen)
                            <option value="{{ strtolower($origen) }}">{{ $origen }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border shadow-sm"
                 style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="tablaRecepciones">
                        <thead>
                            <tr style="background-color: #284B39; color: #FCF8EC;">
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">#</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">PRODUCTOR</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">ORIGEN</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">FECHA</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">LIBRAS (LBS)</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">OBSERVACIONES</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: #DEC994;">
                            @forelse ($lotsReceptions as $lotReception)
                                <tr class="fila-recepcion bg-[#FCF8EC] hover:bg-[#F3E3B6] transition-colors duration-150"
                                    data-texto="{{ strtolower($lotReception->id . ' ' . $lotReception->producer . ' ' . $lotReception->origin . ' ' . $lotReception->date . ' ' . ($lotReception->observations ?? $lotReception->remarks ?? '')) }}"
                                    data-origen="{{ strtolower($lotReception->origin ?? '') }}">
                                    <td class="py-4 px-5 text-sm font-medium" style="color: #181A18;">{{ str_pad($lotReception->id, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-4 px-5 text-sm font-semibold" style="color: #181A18;">{{ $lotReception->producer }}</td>
                                    <td class="py-4 px-5 text-sm" style="color: #181A18;">{{ $lotReception->origin }}</td>
                                    <td class="py-4 px-5 text-sm" style="color: #181A18;">{{ $lotReception->date }}</td>
                                    <td class="py-4 px-5 text-sm font-semibold" style="color: #181A18;">{{ number_format($lotReception->pounds_received, 2) }} Lbs</td>
                                    <td class="py-4 px-5 text-sm">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                                              style="background-color: #E1EAE3; color: #3B5E4B;">
                                            {{ Str::limit($lotReception->observations ?? $lotReception->remarks ?? 'Sin observaciones', 35) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-sm text-center whitespace-nowrap">
                                        <div class="inline-flex items-center justify-center gap-3" style="color: #181A18;">
                                            <a href="{{ route('lots_receptions.show', $lotReception) }}"
                                               title="Ver"
                                               class="hover:opacity-70 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            <a href="{{ route('lots_receptions.edit', $lotReception) }}"
                                               title="Editar"
                                               class="hover:opacity-70 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                                </svg>
                                            </a>
                                            <button type="button"
                                                    title="Eliminar"
                                                    data-url="{{ route('lots_receptions.destroy', $lotReception) }}"
                                                    onclick="document.getElementById('formEliminarRecepcion').action = this.dataset.url; document.getElementById('estadoConfirmarEliminarRecepcion').style.display = 'block'; document.getElementById('estadoEliminandoRecepcion').style.display = 'none'; document.getElementById('modalEliminarRecepcion').style.display = 'flex';"
                                                    class="cursor-pointer hover:text-[#991B1B] transition align-middle focus:outline-none">
                                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 px-6 text-center text-sm" style="color: #3B5E4B;">
                                        No hay recepciones de lotes registradas todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
                <div class="flex items-center gap-4">
                    <span id="contadorRegistros" class="text-sm" style="color: #181A18;">
                        Mostrando 1–{{ $lotsReceptions->count() }} de {{ $lotsReceptions->count() }} {{ $lotsReceptions->count() === 1 ? 'recepción activa' : 'recepciones activas' }}
                    </span>
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold hover:underline" style="color: #284B39;">
                        ← Panel Principal
                    </a>
                </div>

                @if (method_exists($lotsReceptions, 'links') && $lotsReceptions->hasPages())
                    <div>
                        {{ $lotsReceptions->links() }}
                    </div>
                @else
                    <div class="flex items-center gap-1.5">
                        <span class="px-3 py-1.5 rounded-lg border text-xs font-medium" style="background-color: #FCF8EC; border-color: #DEC994; color: #C9B994;">
                            &lt;
                        </span>
                        <span class="px-3 py-1.5 rounded-lg text-xs font-bold" style="background-color: #284B39; color: #FCF8EC;">
                            1
                        </span>
                        <span class="px-3 py-1.5 rounded-lg border text-xs font-medium" style="background-color: #FCF8EC; border-color: #DEC994; color: #C9B994;">
                            &gt;
                        </span>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <div id="modalEliminarRecepcion"
         class="fixed inset-0 z-[9999] items-center justify-center p-4 backdrop-blur-md"
         style="display: none; background-color: rgba(40, 75, 57, 0.28);"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">

        <div class="fixed inset-0"
             onclick="document.getElementById('modalEliminarRecepcion').style.display='none'"
             aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-md rounded-3xl p-8 text-center shadow-2xl border"
             style="background-color: #FCF8EC; border-color: #DEC994;">

            <div class="mx-auto flex justify-center" style="color: #284B39;">
                <svg class="h-14 w-14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
            </div>

            <div id="estadoConfirmarEliminarRecepcion">
                <h3 class="mt-4 text-xl sm:text-2xl font-bold leading-snug" id="modal-title" style="color: #181A18;">
                    ¿Estás seguro de eliminar?
                </h3>

                <p class="mt-2.5 text-sm leading-relaxed" style="color: #3B5E4B;">
                    Esta acción no se puede deshacer. Se eliminará el registro permanentemente del sistema.
                </p>

                <div class="mt-7 flex items-center justify-center gap-3">
                    <button type="button"
                            onclick="document.getElementById('modalEliminarRecepcion').style.display='none'"
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:opacity-90 focus:outline-none"
                            style="background-color: #B91C1C;">
                        Cancelar
                    </button>

                    <form id="formEliminarRecepcion"
                          action=""
                          method="POST"
                          class="inline"
                          onsubmit="document.getElementById('estadoConfirmarEliminarRecepcion').style.display='none'; document.getElementById('estadoEliminandoRecepcion').style.display='block';">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-semibold transition hover:opacity-95 shadow-sm focus:outline-none"
                                style="background-color: #284B39; color: #FCF8EC;">
                            Sí, eliminar
                        </button>
                    </form>
                </div>
            </div>

            <div id="estadoEliminandoRecepcion" style="display: none;" class="py-3">
                <div class="mx-auto mb-3 h-7 w-7 animate-spin rounded-full border-2 border-t-transparent"
                     style="border-color: #284B39; border-top-color: transparent;"></div>
                <h3 class="text-xl font-bold" style="color: #181A18;">
                    Eliminando registro...
                </h3>
                <p class="mt-2 text-sm" style="color: #3B5E4B;">
                    Espera un momento mientras se completa la acción.
                </p>
            </div>
        </div>
    </div>

    <script>
        function filtrarTablaIndex() {
            const inputBusqueda = document.getElementById('buscarRecepcion');
            const inputFiltro = document.getElementById('filtroOrigen');
            if (!inputBusqueda || !inputFiltro) return;

            const texto = inputBusqueda.value.toLowerCase().trim();
            const origen = inputFiltro.value.toLowerCase().trim();
            const filas = document.querySelectorAll('.fila-recepcion');
            let visibles = 0;

            filas.forEach(fila => {
                const coincideTexto = fila.dataset.texto.includes(texto);
                const coincideOrigen = origen === '' || fila.dataset.origen === origen;

                if (coincideTexto && coincideOrigen) {
                    fila.style.display = '';
                    visibles++;
                } else {
                    fila.style.display = 'none';
                }
            });

            const contador = document.getElementById('contadorRegistros');
            if (contador) {
                contador.textContent = `Mostrando ${visibles > 0 ? 1 : 0}–${visibles} de ${visibles} ${visibles === 1 ? 'recepción activa' : 'recepciones activas'}`;
            }
        }
    </script>
</x-app-layout>
