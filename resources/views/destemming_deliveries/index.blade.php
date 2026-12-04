<x-app-layout>
    @php
        $entregas = $destemming_deliveries ?? $destemmingDeliveries ?? collect();
        $esPaginado = method_exists($entregas, 'total');
        $totalRegistros = $esPaginado ? $entregas->total() : $entregas->count();
        $inicioRegistros = $esPaginado ? ($entregas->firstItem() ?? 0) : ($entregas->count() > 0 ? 1 : 0);
        $finRegistros = $esPaginado ? ($entregas->lastItem() ?? 0) : $entregas->count();

        $pilonesUnicos = $entregas->map(function ($item) {
            return $item->pilon->number ?? ('Pilón #' . $item->pilon_id);
        })->filter()->unique()->values();
    @endphp

    <div class="py-8 px-6 sm:px-8">
        <div class="max-w-7xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #8A7430;">
                        ÁREA 03 · DESPALILLO
                    </p>
                    <h2 class="font-bold text-3xl tracking-tight mt-0.5" style="color: #181A18;">
                        {{ __('Entregas de Despalillo') }}
                    </h2>
                </div>
                <a href="{{ route('destemming_deliveries.create') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold rounded-xl transition hover:opacity-95 shadow-sm"
                   style="background-color: #284B39; color: #FCF8EC;">
                    + Nueva Entrega
                </a>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3">
                <div class="w-full sm:w-72">
                    <input type="text"
                           id="buscarEntrega"
                           onkeyup="filtrarTablaEntregas()"
                           autocomplete="off"
                           placeholder="Buscar entrega..."
                           class="w-full px-4 py-2 text-sm rounded-xl border focus:outline-none transition"
                           style="background-color: #FCF8EC; border-color: #DEC994; color: #181A18;">
                </div>
                <div class="w-full sm:w-44">
                    <select id="filtroEntrega"
                            onchange="filtrarTablaEntregas()"
                            class="w-full px-3.5 py-2 text-sm font-medium rounded-xl border focus:outline-none transition"
                            style="background-color: #FCF8EC; border-color: #DEC994; color: #181A18;">
                        <option value="">Filtro</option>
                        @foreach ($pilonesUnicos as $pilonFiltro)
                            <option value="{{ strtolower($pilonFiltro) }}">{{ $pilonFiltro }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border shadow-sm"
                 style="background-color: #FCF8EC; border-color: #DEC994;">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="tablaEntregas">
                        <thead>
                            <tr style="background-color: #284B39; color: #FCF8EC;">
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">#</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">PILÓN</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">PREPARACIÓN</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">FECHA DE ENTREGA</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">BOLSAS ENTREGADAS</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: #DEC994;">
                            @forelse ($entregas as $deliveries)
                                @php
                                    $pilonNombre = $deliveries->pilon->number ?? ('Pilón #' . $deliveries->pilon_id);
                                    $prepTexto = 'Prep #' . $deliveries->destemming_preparation_id;
                                    if ($deliveries->destemming_preparation && !empty($deliveries->destemming_preparation->wet_date)) {
                                        $prepTexto .= ' (' . \Carbon\Carbon::parse($deliveries->destemming_preparation->wet_date)->format('d/m/y') . ')';
                                    }
                                    $fechaEntrega = !empty($deliveries->delivery_date)
                                        ? \Carbon\Carbon::parse($deliveries->delivery_date)->format('d/m/Y')
                                        : '—';
                                    $numeroFila = $esPaginado
                                        ? ($entregas->firstItem() + $loop->index)
                                        : $loop->iteration;
                                @endphp
                                <tr class="fila-entrega bg-[#FCF8EC] hover:bg-[#F3E3B6] transition-colors duration-150"
                                    data-texto="{{ strtolower($deliveries->id . ' ' . $pilonNombre . ' ' . $prepTexto . ' ' . $fechaEntrega . ' ' . $deliveries->bags_delivered) }}"
                                    data-pilon="{{ strtolower($pilonNombre) }}">
                                    <td class="py-4 px-5 text-sm font-medium" style="color: #181A18;">
                                        {{ str_pad($numeroFila, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="py-4 px-5 text-sm font-semibold" style="color: #181A18;">
                                        {{ $pilonNombre }}
                                    </td>
                                    <td class="py-4 px-5 text-sm">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                                              style="background-color: #E1EAE3; color: #3B5E4B;">
                                            {{ $prepTexto }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-sm" style="color: #181A18;">
                                        {{ $fechaEntrega }}
                                    </td>
                                    <td class="py-4 px-5 text-sm font-semibold" style="color: #181A18;">
                                        {{ number_format((int) $deliveries->bags_delivered, 0) }} {{ (int) $deliveries->bags_delivered === 1 ? 'bolsa' : 'bolsas' }}
                                    </td>
                                    <td class="py-4 px-5 text-sm text-center whitespace-nowrap">
                                        <div class="inline-flex items-center justify-center gap-3" style="color: #181A18;">
                                            <a href="{{ route('destemming_deliveries.show', $deliveries->id) }}"
                                               title="Ver"
                                               class="hover:opacity-70 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            <a href="{{ route('destemming_deliveries.edit', $deliveries->id) }}"
                                               title="Editar"
                                               class="hover:opacity-70 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                                </svg>
                                            </a>
                                            <button type="button"
                                                    title="Eliminar"
                                                    data-url="{{ route('destemming_deliveries.destroy', $deliveries->id) }}"
                                                    onclick="document.getElementById('formEliminarEntrega').action = this.dataset.url; document.getElementById('estadoConfirmarEliminarEntrega').style.display = 'block'; document.getElementById('estadoEliminandoEntrega').style.display = 'none'; document.getElementById('modalEliminarEntrega').style.display = 'flex';"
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
                                            <p class="text-sm font-medium">No hay entregas de despalillo registradas</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
                <div class="flex items-center gap-4">
                    <span id="contadorEntregas" class="text-sm" style="color: #181A18;">
                        Mostrando {{ $inicioRegistros }}–{{ $finRegistros }} de {{ $totalRegistros }} {{ $totalRegistros === 1 ? 'entrega activa' : 'entregas activas' }}
                    </span>
                    <a href="{{ url('/destemmings-menu') }}" class="text-sm font-semibold hover:underline" style="color: #284B39;">
                        ← Menú de Despalillo
                    </a>
                </div>

                @if ($esPaginado && $entregas->hasPages())
                    <div class="flex items-center gap-1.5">
                        @if ($entregas->onFirstPage())
                            <span class="px-3 py-1.5 rounded-lg border text-xs font-medium"
                                  style="background-color: #FCF8EC; border-color: #DEC994; color: #C9B994;">
                                &lt;
                            </span>
                        @else
                            <a href="{{ $entregas->previousPageUrl() }}"
                               class="px-3 py-1.5 rounded-lg border text-xs font-medium transition hover:bg-[#F3E3B6]"
                               style="background-color: #FCF8EC; border-color: #DEC994; color: #284B39;">
                                &lt;
                            </a>
                        @endif

                        @foreach ($entregas->getUrlRange(1, $entregas->lastPage()) as $page => $url)
                            @if ($page == $entregas->currentPage())
                                <span class="px-3 py-1.5 rounded-lg text-xs font-bold"
                                      style="background-color: #284B39; color: #FCF8EC;">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition hover:bg-[#F3E3B6]"
                                   style="background-color: #FCF8EC; border-color: #DEC994; color: #284B39;">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($entregas->hasMorePages())
                            <a href="{{ $entregas->nextPageUrl() }}"
                               class="px-3 py-1.5 rounded-lg border text-xs font-medium transition hover:bg-[#F3E3B6]"
                               style="background-color: #FCF8EC; border-color: #DEC994; color: #284B39;">
                                &gt;
                            </a>
                        @else
                            <span class="px-3 py-1.5 rounded-lg border text-xs font-medium"
                                  style="background-color: #FCF8EC; border-color: #DEC994; color: #C9B994;">
                                &gt;
                            </span>
                        @endif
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

    <div id="modalEliminarEntrega"
         class="fixed inset-0 z-[9999] items-center justify-center p-4 backdrop-blur-md"
         style="display: none; background-color: rgba(40, 75, 57, 0.28);"
         aria-labelledby="modal-title-entrega"
         role="dialog"
         aria-modal="true">

        <div class="fixed inset-0"
             onclick="document.getElementById('modalEliminarEntrega').style.display='none'"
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

            <div id="estadoConfirmarEliminarEntrega">
                <h3 class="mt-4 text-xl sm:text-2xl font-bold leading-snug" id="modal-title-entrega" style="color: #181A18;">
                    ¿Estás seguro de eliminar?
                </h3>

                <p class="mt-2.5 text-sm leading-relaxed" style="color: #3B5E4B;">
                    Esta acción no se puede deshacer. Se eliminará el registro permanentemente del sistema.
                </p>

                <div class="mt-7 flex items-center justify-center gap-3">
                    <button type="button"
                            onclick="document.getElementById('modalEliminarEntrega').style.display='none'"
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:opacity-90 focus:outline-none"
                            style="background-color: #B91C1C;">
                        Cancelar
                    </button>

                    <form id="formEliminarEntrega"
                          action=""
                          method="POST"
                          class="inline"
                          onsubmit="document.getElementById('estadoConfirmarEliminarEntrega').style.display='none'; document.getElementById('estadoEliminandoEntrega').style.display='block';">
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

            <div id="estadoEliminandoEntrega" style="display: none;" class="py-3">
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
        function filtrarTablaEntregas() {
            const inputBusqueda = document.getElementById('buscarEntrega');
            const inputFiltro = document.getElementById('filtroEntrega');
            if (!inputBusqueda || !inputFiltro) return;

            const texto = inputBusqueda.value.toLowerCase().trim();
            const pilon = inputFiltro.value.toLowerCase().trim();
            const filas = document.querySelectorAll('.fila-entrega');
            let visibles = 0;

            filas.forEach(fila => {
                const coincideTexto = fila.dataset.texto.includes(texto);
                const coincidePilon = pilon === '' || fila.dataset.pilon === pilon;

                if (coincideTexto && coincidePilon) {
                    fila.style.display = '';
                    visibles++;
                } else {
                    fila.style.display = 'none';
                }
            });

            const contador = document.getElementById('contadorEntregas');
            if (contador) {
                contador.textContent = `Mostrando ${visibles > 0 ? 1 : 0}–${visibles} de ${visibles} ${visibles === 1 ? 'entrega activa' : 'entregas activas'}`;
            }
        }
    </script>
</x-app-layout>
