<?php

namespace App\Http\Controllers;

use App\Exports\AreaReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // ===========================
    // ÁREA 01: RECEPCIÓN
    // ===========================
    public function receptionsPdf(Request $request)
    {
        $data = $this->buildReceptionsData($request);
        return $this->renderPdf($data, 'DESPANIC-Recepcion-' . now()->format('Y-m-d') . '.pdf');
    }

    public function receptionsExcel(Request $request)
    {
        $data = $this->buildReceptionsData($request);
        return Excel::download(
            new AreaReportExport('Recepción', $data['headings'], $data['rows']),
            'DESPANIC-Recepcion-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function buildReceptionsData(Request $request): array
    {
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        $items = DB::table('lots_receptions')
            ->when($desde, fn ($q) => $q->whereDate('date', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('date', '<=', $hasta))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $totalLbs = (float) $items->sum('pounds_received');

        $rows = $items->map(fn ($r) => [
            str_pad((string) $r->id, 2, '0', STR_PAD_LEFT),
            $r->producer,
            $r->origin,
            $this->fmtDate($r->date),
            number_format((float) $r->pounds_received, 2),
            $r->remarks ?: 'Sin observaciones',
        ]);

        return [
            'area'     => 'Área 01 · Recepción de Materia Prima',
            'titulo'   => 'Reporte de Recepción de Lotes',
            'desde'    => $desde,
            'hasta'    => $hasta,
            'headings' => ['ID', 'Productor', 'Origen', 'Fecha', 'Libras (Lbs)', 'Observaciones'],
            'rows'     => $rows,
            'resumen'  => [
                'Total de lotes'   => $items->count(),
                'Libras recibidas' => number_format($totalLbs, 2) . ' lbs',
            ],
        ];
    }

    // ===========================
    // ÁREA 02: PILONES
    // ===========================
    public function pilonsPdf(Request $request)
    {
        $data = $this->buildPilonsData($request);
        return $this->renderPdf($data, 'DESPANIC-Pilones-' . now()->format('Y-m-d') . '.pdf');
    }

    public function pilonsExcel(Request $request)
    {
        $data = $this->buildPilonsData($request);
        return Excel::download(
            new AreaReportExport('Pilones', $data['headings'], $data['rows']),
            'DESPANIC-Pilones-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function buildPilonsData(Request $request): array
    {
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        $items = DB::table('pilons')
            ->when($desde, fn ($q) => $q->whereDate('assembly_date', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('assembly_date', '<=', $hasta))
            ->orderByDesc('assembly_date')
            ->orderByDesc('id')
            ->get();

        $tempsByPilon = DB::table('temperatures')
            ->orderByDesc('date_time')
            ->orderByDesc('id')
            ->get()
            ->groupBy('pilon_id');

        $eventsByPilon = DB::table('events')
            ->get()
            ->groupBy('pilon_id');

        $totalLbs = (float) $items->sum('weight');

        $rows = $items->map(function ($r) use ($tempsByPilon, $eventsByPilon) {
            $ultimaTemp  = $tempsByPilon->get($r->id)?->first();
            $cantEventos = $eventsByPilon->get($r->id)?->count() ?? 0;

            return [
                $r->number,
                number_format((float) $r->weight, 2),
                $this->fmtDate($r->assembly_date),
                $r->status,
                $ultimaTemp ? number_format((float) $ultimaTemp->temperature_fahrenheit, 2) . ' °F' : 'Sin lectura',
                (string) $cantEventos,
            ];
        });

        return [
            'area'     => 'Área 02 · Pilones y Fermentación',
            'titulo'   => 'Reporte de Control de Pilones',
            'desde'    => $desde,
            'hasta'    => $hasta,
            'headings' => ['Pilón', 'Peso (Lbs)', 'Fecha Armado', 'Estado', 'Última Temp.', 'Eventos / Virajes'],
            'rows'     => $rows,
            'resumen'  => [
                'Pilones registrados' => $items->count(),
                'Total en pilones'    => number_format($totalLbs, 2) . ' lbs',
            ],
        ];
    }

    // ===========================
    // ÁREA 03: DESPALILLO
    // ===========================
    public function destemmingPdf(Request $request)
    {
        $data = $this->buildDestemmingData($request);
        return $this->renderPdf($data, 'DESPANIC-Despalillo-' . now()->format('Y-m-d') . '.pdf');
    }

    public function destemmingExcel(Request $request)
    {
        $data = $this->buildDestemmingData($request);
        return Excel::download(
            new AreaReportExport('Despalillo', $data['headings'], $data['rows']),
            'DESPANIC-Despalillo-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function buildDestemmingData(Request $request): array
    {
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        $pilonsMap = DB::table('pilons')->pluck('number', 'id');

        $items = DB::table('vein_destemmings')
            ->when($desde, fn ($q) => $q->whereDate('date_weighing', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('date_weighing', '<=', $hasta))
            ->orderByDesc('date_weighing')
            ->orderByDesc('id')
            ->get();

        $totalSacos = (int) $items->sum('amount_bags');
        $totalVena  = (float) $items->sum('total_pounds');

        $rows = $items->map(fn ($r) => [
            str_pad((string) $r->id, 2, '0', STR_PAD_LEFT),
            $pilonsMap->get($r->pilon_id, 'Pilón #' . $r->pilon_id),
            $this->fmtDate($r->date_weighing),
            (string) $r->amount_bags,
            number_format((float) $r->total_pounds, 2),
            $r->vein_destemming ?: 'Sin detalle',
        ]);

        return [
            'area'     => 'Área 03 · Despalillo',
            'titulo'   => 'Reporte de Vena y Producción de Despalillo',
            'desde'    => $desde,
            'hasta'    => $hasta,
            'headings' => ['ID', 'Pilón', 'Fecha Pesaje', 'Sacos', 'Libras Totales', 'Detalle'],
            'rows'     => $rows,
            'resumen'  => [
                'Registros'    => $items->count(),
                'Total sacos'  => $totalSacos,
                'Total libras' => number_format($totalVena, 2) . ' lbs',
            ],
        ];
    }

    // ===========================
    // ÁREA 04: SECADERO
    // ===========================
    public function dryingPdf(Request $request)
    {
        $data = $this->buildDryingData($request);
        return $this->renderPdf($data, 'DESPANIC-Secadero-' . now()->format('Y-m-d') . '.pdf');
    }

    public function dryingExcel(Request $request)
    {
        $data = $this->buildDryingData($request);
        return Excel::download(
            new AreaReportExport('Secadero', $data['headings'], $data['rows']),
            'DESPANIC-Secadero-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function buildDryingData(Request $request): array
    {
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        $classesMap = DB::table('tobacco_classes')->pluck('name', 'id');

        $items = DB::table('exit_dryings')
            ->when($desde, fn ($q) => $q->whereDate('pickup_date', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('pickup_date', '<=', $hasta))
            ->orderByDesc('pickup_date')
            ->orderByDesc('id')
            ->get();

        $totalEntrada = (float) $items->sum('humedity_weight_entry');
        $totalSalida  = (float) $items->sum('weight_dry_exit');
        $mermaPct     = $totalEntrada > 0 ? round((($totalEntrada - $totalSalida) / $totalEntrada) * 100, 1) : 0;

        $rows = $items->map(function ($r) use ($classesMap) {
            $entrada = (float) $r->humedity_weight_entry;
            $salida  = (float) $r->weight_dry_exit;
            $merma   = $entrada > 0 ? round((($entrada - $salida) / $entrada) * 100, 1) . '%' : '0%';

            return [
                'Rec #' . $r->drying_reception_id,
                $this->fmtDate($r->pickup_date),
                $classesMap->get($r->tobacco_classes_id, 'Clase #' . $r->tobacco_classes_id),
                number_format($entrada, 2),
                number_format($salida, 2),
                $merma,
                (string) $r->quantity_bale,
                number_format((float) $r->remnat_weight, 2),
            ];
        });

        return [
            'area'     => 'Área 04 · Secadero y Hornos',
            'titulo'   => 'Reporte de Salidas y Merma de Secado',
            'desde'    => $desde,
            'hasta'    => $hasta,
            'headings' => ['Recepción', 'Fecha Salida', 'Clase Tabaco', 'Peso Húmedo (Lbs)', 'Peso Seco (Lbs)', 'Merma %', 'Pacas', 'Remanente (Lbs)'],
            'rows'     => $rows,
            'resumen'  => [
                'Total entrada húmeda' => number_format($totalEntrada, 2) . ' lbs',
                'Total salida seca'    => number_format($totalSalida, 2) . ' lbs',
                'Merma promedio'       => $mermaPct . '%',
            ],
        ];
    }

    // ===========================
    // ÁREA 05: PACAS
    // ===========================
    public function balesPdf(Request $request)
    {
        $data = $this->buildBalesData($request);
        return $this->renderPdf($data, 'DESPANIC-Pacas-' . now()->format('Y-m-d') . '.pdf');
    }

    public function balesExcel(Request $request)
    {
        $data = $this->buildBalesData($request);
        return Excel::download(
            new AreaReportExport('Empaque Pacas', $data['headings'], $data['rows']),
            'DESPANIC-Pacas-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function buildBalesData(Request $request): array
    {
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        $items = DB::table('bale_packagings')
            ->when($desde, fn ($q) => $q->whereDate('packing_date', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('packing_date', '<=', $hasta))
            ->orderByDesc('packing_date')
            ->orderByDesc('id')
            ->get();

        $totalPeso = (float) $items->sum('net_weight');

        $rows = $items->map(fn ($r) => [
            $r->bale_number,
            $this->fmtDate($r->packing_date),
            $r->class_name,
            $r->provenance,
            $r->pylon_origin ?: '—',
            number_format((float) $r->net_weight, 2),
            $r->status_bale,
        ]);

        return [
            'area'     => 'Área 05 · Empaque y Pacas',
            'titulo'   => 'Reporte de Inventario y Empaque de Pacas',
            'desde'    => $desde,
            'hasta'    => $hasta,
            'headings' => ['N° Paca', 'Fecha Empaque', 'Clase Tabaco', 'Procedencia', 'Pilón Origen', 'Peso Neto (Lbs)', 'Estado'],
            'rows'     => $rows,
            'resumen'  => [
                'Total pacas' => $items->count(),
                'Peso total'  => number_format($totalPeso, 2) . ' lbs',
            ],
        ];
    }

    // ===========================
    // UTILIDADES
    // ===========================
    private function renderPdf(array $data, string $filename)
    {
        $pdf = Pdf::loadView('reports.pdf.area_report', array_merge($data, [
            'generadoPor'  => auth()->user()?->name ?? 'Sistema',
            'rolUsuario'   => auth()->user()?->getRoleNames()->first() ?? 'Usuario',
            'fechaEmision' => now()->format('d/m/Y H:i'),
        ]))->setPaper('letter', 'portrait');

        return $pdf->download($filename);
    }

    private function fmtDate(mixed $value): string
    {
        if (empty($value)) {
            return '—';
        }

        try {
            return Carbon::parse($value)->format('d/m/Y');
        } catch (\Throwable) {
            return (string) $value;
        }
    }
}
