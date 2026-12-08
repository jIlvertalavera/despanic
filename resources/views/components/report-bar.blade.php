@props([
    'title' => 'Reportes del Área',
    'pdfRoute',
    'excelRoute',
])

@php
    $uid = 'rep_' . substr(md5($pdfRoute), 0, 8);
@endphp

<div class="rounded-2xl border p-5 shadow-sm flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4"
     style="background-color: #FCF8EC; border-color: #DEC994;">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-widest" style="color: #8A7430;">
            EXPORTACIÓN OFICIAL
        </p>
        <h3 class="text-base font-bold mt-0.5" style="color: #284B39;">
            {{ $title }}
        </h3>
        <p class="text-xs mt-0.5" style="color: #3B5E4B;">
            Filtra por fechas si lo necesitas o deja vacío para exportar todo el historial.
        </p>
    </div>

    <div class="flex flex-wrap items-end gap-3">
        <div>
            <label for="{{ $uid }}_desde" class="block text-[11px] font-bold uppercase mb-1" style="color: #284B39;">
                Desde
            </label>
            <input type="date"
                   id="{{ $uid }}_desde"
                   class="px-3 py-2 text-xs rounded-xl border focus:outline-none"
                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
        </div>

        <div>
            <label for="{{ $uid }}_hasta" class="block text-[11px] font-bold uppercase mb-1" style="color: #284B39;">
                Hasta
            </label>
            <input type="date"
                   id="{{ $uid }}_hasta"
                   class="px-3 py-2 text-xs rounded-xl border focus:outline-none"
                   style="background-color: #FFFFFF; border-color: #DEC994; color: #181A18;">
        </div>

        <button type="button"
                onclick="(function(){
                    const d = document.getElementById('{{ $uid }}_desde').value;
                    const h = document.getElementById('{{ $uid }}_hasta').value;
                    const p = new URLSearchParams();
                    if (d) p.append('desde', d);
                    if (h) p.append('hasta', h);
                    window.location.href = p.toString() ? '{{ $pdfRoute }}?' + p.toString() : '{{ $pdfRoute }}';
                })()"
                class="px-4 py-2.5 rounded-xl text-xs font-bold text-white transition hover:opacity-90 shadow-sm"
                style="background-color: #991B1B;">
            Descargar PDF
        </button>

        <button type="button"
                onclick="(function(){
                    const d = document.getElementById('{{ $uid }}_desde').value;
                    const h = document.getElementById('{{ $uid }}_hasta').value;
                    const p = new URLSearchParams();
                    if (d) p.append('desde', d);
                    if (h) p.append('hasta', h);
                    window.location.href = p.toString() ? '{{ $excelRoute }}?' + p.toString() : '{{ $excelRoute }}';
                })()"
                class="px-4 py-2.5 rounded-xl text-xs font-bold transition hover:opacity-95 shadow-sm"
                style="background-color: #284B39; color: #FCF8EC;">
            Descargar Excel
        </button>
    </div>
</div>
