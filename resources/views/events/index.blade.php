<x-app-layout>
    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-7xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 02 · FERMENTACIÓN EN PILONES
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #181A18;">
                        {{ __('Eventos de Pilones') }}
                    </h2>
                </div>
                <a href="{{ route('events.create') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold rounded-xl transition hover:opacity-95 shadow-sm"
                   style="background-color: #284B39; color: #FCF8EC;">
                    + Nuevo Evento
                </a>
            </div>

            @php
                $coleccionEventos = $events ?? collect();
                $tiposEvento = $coleccionEventos->map(function ($item) {
                    return $item->event_type ?? $item->type ?? null;
                })->filter()->unique();
                $inicioNumeracion = method_exists($coleccionEventos, 'firstItem') ? ($coleccionEventos->firstItem() ?? 1) : 1;
            @endphp

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3">
                <div class="w-full sm:w-72">
                    <input type="text"
                           id="buscarEvento"
                           onkeyup="filtrarTablaEventos()"
                           autocomplete="off"
                           placeholder="Buscar evento o pilón..."
                           class="w-full px-4 py-2 text-sm rounded-xl border focus:outline-none transition"
                           style="background-color: #FCF8EC; border-color: #DEC994; color: #181A18;">
                </div>
                <div class="w-full sm:w-44">
                    <select id="filtroTipoEvento"
                            onchange="filtrarTablaEventos()"
                            class="w-full px-3.5 py-2 text-sm font-medium rounded-xl border focus:outline-none transition"
                            style="background-color: #FCF8EC; border-color: #DEC994; color: #181A18;">
                        <option value="">Filtro</option>
                        @foreach ($tiposEvento as $tipo)
                            <option value="{{ strtolower($tipo) }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border shadow-sm"
                 style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="tablaEventos">
                        <thead>
                            <tr style="background-color: #284B39; color: #FCF8EC;">
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider w-16">#</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">PILÓN</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">TIPO DE EVENTO</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">FECHA</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">OBSERVACIONES</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: #DEC994;">
                            @forelse ($coleccionEventos as $event)
                                @php
                                    $pilonEtiqueta = $event->pilon->number ?? $event->pilons->number ?? ('Pilón #' . $event->pilon_id);
                                    $tipoEvento = $event->event_type ?? $event->type ?? 'Evento';
                                    $fechaEvento = $event->date ?? $event->event_date ?? '';
                                    $observacionesEvento = $event->observations ?? $event->remarks ?? $event->description ?? 'Sin observaciones';
                                    $numeroFila = $inicioNumeracion + $loop->index;
                                @endphp
                                <tr class="fila-evento bg-[#FCF8EC] hover:bg-[#F3E3B6] transition-colors duration-150"
                                    data-texto="{{ strtolower($event->id . ' ' . $pilonEtiqueta . ' ' . $tipoEvento . ' ' . $fechaEvento . ' ' . $observacionesEvento) }}"
                                    data-tipo="{{ strtolower($tipoEvento) }}">
                                    <td class="py-4 px-5 text-sm font-medium" style="color: #181A18;">
                                        {{ str_pad($numeroFila, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="py-4 px-5 text-sm">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                                              style="background-color: #E1EAE3; color: #3B5E4B;">
                                            {{ $pilonEtiqueta }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-sm font-semibold" style="color: #181A18;">
                                        {{ $tipoEvento }}
                                    </td>
                                    <td class="py-4 px-5 text-sm" style="color: #181A18;">
                                        {{ $fechaEvento }}
                                    </td>
                                    <td class="py-4 px-5 text-sm" style="color: #3B5E4B;">
                                        {{ Str::limit($observacionesEvento, 40) }}
                                    </td>
                                    <td class="py-4 px-5 text-sm text-center whitespace-nowrap">
                                        <div class="inline-flex items-center justify-center gap-3" style="color: #181A18;">
                                            <a href="{{ route('events.show', $event->id) }}"
                                               title="Ver"
                                               class="hover:opacity-70 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            <a href="{{ route('events.edit', $event->id) }}"
                                               title="Editar"
                                               class="hover:opacity-70 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                                </svg>
                                            </a>
                                            <button type="button"
                                                    title="Eliminar"
                                                    data-url="{{ route('events.destroy', $event->id) }}"
                                                    onclick="document.getElementById('formEliminarEvento').action = this.dataset.url; document.getElementById('estadoConfirmarEliminarEvento').style.display = 'block'; document.getElementById('estadoEliminandoEvento').style.display = 'none'; document.getElementById('modalEliminarEvento').style.display = 'flex';"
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
                                    <td colspan="6" class="py-14 px-6 text-center">
                                        <div class="flex flex-col items-center justify-center gap-2" style="color: #3B5E4B;">
                                            <svg class="w-9 h-9 opacity-60" style="color: #8A7430;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <p class="text-sm font-medium">No hay eventos registrados</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @php
                $totalRegistros = method_exists($coleccionEventos, 'total') ? $coleccionEventos->total() : $coleccionEventos->count();
                $desdeRegistro = method_exists($coleccionEventos, 'firstItem') ? ($coleccionEventos->firstItem() ?? 0) : ($coleccionEventos->count() > 0 ? 1 : 0);
                $hastaRegistro = method_exists($coleccionEventos, 'lastItem') ? ($coleccionEventos->lastItem() ?? 0) : $coleccionEventos->count();
            @endphp

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
                <div class="flex items-center gap-4">
                    <span id="contadorEventos"
                          data-total="{{ $totalRegistros }}"
                          class="text-sm"
                          style="color: #181A18;">
                        Mostrando {{ $desdeRegistro }}–{{ $hastaRegistro }} de {{ $totalRegistros }} {{ $totalRegistros === 1 ? 'evento activo' : 'eventos activos' }}
                    </span>
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold hover:underline" style="color: #284B39;">
                        ← Panel Principal
                    </a>
                </div>

                @if (method_exists($coleccionEventos, 'links') && $coleccionEventos->hasPages())
                    <div>
                        {{ $coleccionEventos->links() }}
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

    <div id="modalEliminarEvento"
         class="fixed inset-0 z-[9999] items-center justify-center p-4 backdrop-blur-md"
         style="display: none; background-color: rgba(40, 75, 57, 0.28);"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">

        <div class="fixed inset-0"
             onclick="document.getElementById('modalEliminarEvento').style.display='none'"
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

            <div id="estadoConfirmarEliminarEvento">
                <h3 class="mt-4 text-xl sm:text-2xl font-bold leading-snug" id="modal-title" style="color: #181A18;">
                    ¿Estás seguro de eliminar?
                </h3>

                <p class="mt-2.5 text-sm leading-relaxed" style="color: #3B5E4B;">
                    Esta acción no se puede deshacer. Se eliminará el registro permanentemente del sistema.
                </p>

                <div class="mt-7 flex items-center justify-center gap-3">
                    <button type="button"
                            onclick="document.getElementById('modalEliminarEvento').style.display='none'"
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:opacity-90 focus:outline-none"
                            style="background-color: #B91C1C;">
                        Cancelar
                    </button>

                    <form id="formEliminarEvento"
                          action=""
                          method="POST"
                          class="inline"
                          onsubmit="document.getElementById('estadoConfirmarEliminarEvento').style.display='none'; document.getElementById('estadoEliminandoEvento').style.display='block';">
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

            <div id="estadoEliminandoEvento" style="display: none;" class="py-3">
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
        function filtrarTablaEventos() {
            const inputBusqueda = document.getElementById('buscarEvento');
            const inputFiltro = document.getElementById('filtroTipoEvento');
            if (!inputBusqueda || !inputFiltro) return;

            const texto = inputBusqueda.value.toLowerCase().trim();
            const tipo = inputFiltro.value.toLowerCase().trim();
            const hayFiltroActivo = texto !== '' || tipo !== '';
            const filas = document.querySelectorAll('.fila-evento');
            let visibles = 0;

            filas.forEach(fila => {
                const coincideTexto = fila.dataset.texto.includes(texto);
                const coincideTipo = tipo === '' || fila.dataset.tipo === tipo;

                if (coincideTexto && coincideTipo) {
                    fila.style.display = '';
                    visibles++;
                } else {
                    fila.style.display = 'none';
                }
            });

            const contador = document.getElementById('contadorEventos');
            if (contador) {
                const totalBase = parseInt(contador.dataset.total || '0', 10);
                if (!hayFiltroActivo) {
                    contador.textContent = `Mostrando {{ $desdeRegistro }}–{{ $hastaRegistro }} de ${totalBase} ${totalBase === 1 ? 'evento activo' : 'eventos activos'}`;
                } else {
                    contador.textContent = `Mostrando ${visibles > 0 ? 1 : 0}–${visibles} de ${visibles} ${visibles === 1 ? 'evento activo' : 'eventos activos'}`;
                }
            }
        }
    </script>
</x-app-layout>
