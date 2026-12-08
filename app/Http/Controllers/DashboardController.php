<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $esAdmin = $user->hasRole('Administrador General');
        $rolActual = $user->getRoleNames()->first() ?? 'Usuario';

        $mapaPermisos = [
            'Recepción'  => $esAdmin || $user->hasRole('Encargado Recepcion'),
            'Pilones'    => $esAdmin || $user->hasRole('Encargado Pilones'),
            'Despalillo' => $esAdmin || $user->hasRole('Encargado Despalillo'),
            'Secadero'   => $esAdmin || $user->hasRole('Encargado Secadero'),
            'Pacas'      => $esAdmin || $user->hasRole('Encargado Pacas'),
        ];

        $allowedAreas = collect($mapaPermisos)
            ->filter()
            ->keys()
            ->values()
            ->all();

        $areasData = [];
        $movimientos = collect();
        $totalLibrasPlanta = 0.0;
        $pacasTotal = 0;

        // 1. RECEPCIÓN
        if ($mapaPermisos['Recepción']) {
            $lbs = $this->sumColumn('lots_receptions', ['pounds_received', 'pounds', 'weight']);
            $regs = $this->countRows('lots_receptions') + $this->countRows('lots_details');

            $areasData['Recepción'] = [
                'codigo'      => 'Área 01',
                'titulo'      => 'Recepción de Materia Prima',
                'descripcion' => 'Gestión de lotes y proveedores que ingresan a planta.',
                'subtitulo'   => 'Tabaco recibido',
                'actual'      => $lbs,
                'unidad'      => 'lbs',
                'registros'   => $regs,
                'menu_route'  => route('receptions.menu'),
                'create_route'=> route('lots_receptions.create'),
                'pdf_route'   => route('reports.receptions.pdf'),
                'excel_route' => route('reports.receptions.excel'),
            ];

            $totalLibrasPlanta += $lbs;

            if (Schema::hasTable('lots_receptions')) {
                $rows = DB::table('lots_receptions')->orderByDesc('id')->limit(60)->get();
                foreach ($rows as $r) {
                    $fecha = $this->parseDate($r->date ?? $r->created_at ?? null);
                    $movimientos->push([
                        'lote'      => 'LOT-' . str_pad((string) $r->id, 3, '0', STR_PAD_LEFT),
                        'area'      => 'Recepción',
                        'actividad' => 'Recepción de ' . ($r->producer ?? 'Productor') . ' (' . ($r->origin ?? 'Origen') . ')',
                        'tipo'      => 'Entrada',
                        'cantidad'  => number_format((float) ($r->pounds_received ?? 0), 2) . ' lbs',
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Recepción',
                    ]);
                }
            }
        }

        // 2. PILONES
        if ($mapaPermisos['Pilones']) {
            $lbs = $this->sumColumn('pilons', ['weight', 'total_pounds', 'pounds']);
            $regs = $this->countRows('pilons') + $this->countRows('events') + $this->countRows('temperatures');

            $areasData['Pilones'] = [
                'codigo'      => 'Área 02',
                'titulo'      => 'Pilones y Fermentación',
                'descripcion' => 'Control térmico, eventos, giros y armado de pilones.',
                'subtitulo'   => 'En fermentación',
                'actual'      => $lbs,
                'unidad'      => 'lbs',
                'registros'   => $regs,
                'menu_route'  => route('pilons.menu'),
                'create_route'=> route('pilons.create'),
                'pdf_route'   => route('reports.pilons.pdf'),
                'excel_route' => route('reports.pilons.excel'),
            ];

            $totalLibrasPlanta += $lbs;

            if (Schema::hasTable('pilons')) {
                foreach (DB::table('pilons')->orderByDesc('id')->limit(40)->get() as $r) {
                    $fecha = $this->parseDate($r->assembly_date ?? $r->created_at ?? null);
                    $movimientos->push([
                        'lote'      => $r->number ?? ('PIL-' . $r->id),
                        'area'      => 'Pilones',
                        'actividad' => 'Armado de pilón (' . ($r->status ?? 'En Proceso') . ')',
                        'tipo'      => 'Entrada',
                        'cantidad'  => number_format((float) ($r->weight ?? 0), 2) . ' lbs',
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Pilones',
                    ]);
                }
            }

            if (Schema::hasTable('temperatures')) {
                foreach (DB::table('temperatures')->orderByDesc('id')->limit(40)->get() as $r) {
                    $fecha = $this->parseDate($r->date_time ?? $r->created_at ?? null);
                    $movimientos->push([
                        'lote'      => 'Pilón #' . ($r->pilon_id ?? $r->id),
                        'area'      => 'Pilones',
                        'actividad' => 'Lectura térmica registrada',
                        'tipo'      => 'Control',
                        'cantidad'  => number_format((float) ($r->temperature_fahrenheit ?? 0), 1) . ' °F',
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Pilones',
                    ]);
                }
            }
        }

        // 3. DESPALILLO
        if ($mapaPermisos['Despalillo']) {
            $lbsTripa = $this->sumColumn('detailed_destemmings', ['pounds_tripe', 'leaf_pounds', 'pounds', 'total_pounds']);
            $lbsPicadura = $this->sumColumn('detailed_destemmings', ['pounds_sting']);
            $lbsVena = $this->sumColumn('vein_destemmings', ['total_pounds', 'vein_pounds', 'pounds']);
            $lbs = $lbsTripa + $lbsPicadura + $lbsVena;

            $regs = $this->countRows('destemming_preparations')
                + $this->countRows('destemming_deliveries')
                + $this->countRows('detailed_destemmings')
                + $this->countRows('vein_destemmings')
                + $this->countRows('destemming_closures');

            $areasData['Despalillo'] = [
                'codigo'      => 'Área 03',
                'titulo'      => 'Despalillo',
                'descripcion' => 'Control de operarios, entregas, gavetas, venas y clases de tabaco.',
                'subtitulo'   => 'Tabaco procesado',
                'actual'      => $lbs,
                'unidad'      => 'lbs',
                'registros'   => $regs,
                'menu_route'  => route('destemmings.menu'),
                'create_route'=> route('destemming_preparations.create'),
                'pdf_route'   => route('reports.destemming.pdf'),
                'excel_route' => route('reports.destemming.excel'),
            ];

            $totalLibrasPlanta += $lbs;

            if (Schema::hasTable('vein_destemmings')) {
                foreach (DB::table('vein_destemmings')->orderByDesc('id')->limit(40)->get() as $r) {
                    $fecha = $this->parseDate($r->date_weighing ?? $r->created_at ?? null);
                    $movimientos->push([
                        'lote'      => 'VEN-' . str_pad((string) $r->id, 3, '0', STR_PAD_LEFT),
                        'area'      => 'Despalillo',
                        'actividad' => 'Pesaje de vena (' . ($r->amount_bags ?? 0) . ' sacos)',
                        'tipo'      => 'Salida',
                        'cantidad'  => number_format((float) ($r->total_pounds ?? 0), 2) . ' lbs',
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Despalillo',
                    ]);
                }
            }

            if (Schema::hasTable('destemming_deliveries')) {
                foreach (DB::table('destemming_deliveries')->orderByDesc('id')->limit(40)->get() as $r) {
                    $fecha = $this->parseDate($r->delivery_date ?? $r->date ?? $r->created_at ?? null);
                    $peso = $this->extractNumeric($r, ['pounds_delivered', 'pounds', 'total_pounds', 'bags_delivered']);
                    $movimientos->push([
                        'lote'      => 'ENT-' . str_pad((string) $r->id, 3, '0', STR_PAD_LEFT),
                        'area'      => 'Despalillo',
                        'actividad' => 'Entrega a mesa de despalillo',
                        'tipo'      => 'Entrada',
                        'cantidad'  => number_format($peso, 2),
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Despalillo',
                    ]);
                }
            }
        }

        // 4. SECADERO
        if ($mapaPermisos['Secadero']) {
            $lbsEntrada = $this->sumColumn('exit_dryings', ['humedity_weight_entry']);
            $lbsSalida = $this->sumColumn('exit_dryings', ['weight_dry_exit']);
            $lbs = $lbsSalida > 0 ? $lbsSalida : $lbsEntrada;

            $regs = $this->countRows('drying_receptions')
                + $this->countRows('drawers_entrys')
                + $this->countRows('oven_hornos')
                + $this->countRows('exit_dryings')
                + $this->countRows('drying_closures');

            $areasData['Secadero'] = [
                'codigo'      => 'Área 04',
                'titulo'      => 'Secadero y Hornos',
                'descripcion' => 'Monitoreo de ingresos a hornos, cajones y salidas de secado.',
                'subtitulo'   => 'Peso seco procesado',
                'actual'      => $lbs,
                'unidad'      => 'lbs',
                'registros'   => $regs,
                'menu_route'  => route('dryings.menu'),
                'create_route'=> route('drying_receptions.create'),
                'pdf_route'   => route('reports.drying.pdf'),
                'excel_route' => route('reports.drying.excel'),
            ];

            $totalLibrasPlanta += $lbs;

            if (Schema::hasTable('exit_dryings')) {
                foreach (DB::table('exit_dryings')->orderByDesc('id')->limit(40)->get() as $r) {
                    $fecha = $this->parseDate($r->pickup_date ?? $r->created_at ?? null);
                    $movimientos->push([
                        'lote'      => 'SEC-' . str_pad((string) $r->id, 3, '0', STR_PAD_LEFT),
                        'area'      => 'Secadero',
                        'actividad' => 'Salida de secado (' . ($r->quantity_bale ?? 0) . ' pacas)',
                        'tipo'      => 'Salida',
                        'cantidad'  => number_format((float) ($r->weight_dry_exit ?? 0), 2) . ' lbs',
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Secadero',
                    ]);
                }
            }

            if (Schema::hasTable('oven_hornos')) {
                foreach (DB::table('oven_hornos')->orderByDesc('id')->limit(30)->get() as $r) {
                    $fecha = $this->parseDate($r->created_at ?? null);
                    $movimientos->push([
                        'lote'      => 'HOR-' . str_pad((string) $r->id, 3, '0', STR_PAD_LEFT),
                        'area'      => 'Secadero',
                        'actividad' => 'Control térmico de horno',
                        'tipo'      => 'Control',
                        'cantidad'  => number_format((float) ($r->average_temperature ?? 0), 1) . ' °F',
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Secadero',
                    ]);
                }
            }
        }

        // 5. PACAS
        if ($mapaPermisos['Pacas']) {
            $pacasTotal = $this->countRows('bale_packagings');
            $regs = $pacasTotal + $this->countRows('bale_compositions') + $this->countRows('bale_dryings');

            $areasData['Pacas'] = [
                'codigo'      => 'Área 05',
                'titulo'      => 'Empaque y Pacas',
                'descripcion' => 'Registro final de empaque, composición y despacho para exportación.',
                'subtitulo'   => 'Listas para exportación',
                'actual'      => $pacasTotal,
                'unidad'      => 'pacas',
                'registros'   => $regs,
                'menu_route'  => route('bales.menu'),
                'create_route'=> route('bale_packagings.create'),
                'pdf_route'   => route('reports.bales.pdf'),
                'excel_route' => route('reports.bales.excel'),
            ];

            if (Schema::hasTable('bale_packagings')) {
                foreach (DB::table('bale_packagings')->orderByDesc('id')->limit(40)->get() as $r) {
                    $fecha = $this->parseDate($r->packaging_date ?? $r->date ?? $r->created_at ?? null);
                    $peso = $this->extractNumeric($r, ['net_weight', 'weight', 'total_pounds', 'pounds']);
                    $movimientos->push([
                        'lote'      => $r->bale_code ?? $r->code ?? ('PAC-' . str_pad((string) $r->id, 3, '0', STR_PAD_LEFT)),
                        'area'      => 'Pacas',
                        'actividad' => 'Empaque de paca registrada',
                        'tipo'      => 'Salida',
                        'cantidad'  => $peso > 0 ? number_format($peso, 2) . ' lbs' : '1 paca',
                        'fecha'     => $fecha->format('Y-m-d'),
                        'hora'      => $fecha->format('H:i'),
                        'usuario'   => 'Pacas',
                    ]);
                }
            }
        }

        $movimientosOrdenados = $movimientos
            ->sortByDesc(fn ($m) => $m['fecha'] . ' ' . $m['hora'])
            ->values();

        return view('dashboard', [
            'rolActual'         => $rolActual,
            'esAdmin'           => $esAdmin,
            'allowedAreas'      => $allowedAreas,
            'areasData'         => $areasData,
            'movimientos'       => $movimientosOrdenados,
            'totalLibrasPlanta' => $totalLibrasPlanta,
            'pacasTotal'        => $pacasTotal,
        ]);
    }

    private function countRows(string $table): int
    {
        return Schema::hasTable($table) ? (int) DB::table($table)->count() : 0;
    }

    private function sumColumn(string $table, array $candidates): float
    {
        if (! Schema::hasTable($table)) {
            return 0.0;
        }

        foreach ($candidates as $column) {
            if (Schema::hasColumn($table, $column)) {
                return (float) DB::table($table)->sum($column);
            }
        }

        return 0.0;
    }

    private function extractNumeric(object $row, array $candidates): float
    {
        foreach ($candidates as $column) {
            if (isset($row->$column) && is_numeric($row->$column)) {
                return (float) $row->$column;
            }
        }

        return 0.0;
    }

    private function parseDate(mixed $raw): Carbon
    {
        if (empty($raw)) {
            return now();
        }

        try {
            return Carbon::parse($raw);
        } catch (\Throwable) {
            return now();
        }
    }
}
