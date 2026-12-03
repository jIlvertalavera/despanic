<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private function sumarColumnaSegura(string $tabla, array $posiblesColumnas): float
    {
        if (!Schema::hasTable($tabla)) {
            return 0;
        }

        foreach ($posiblesColumnas as $col) {
            if (Schema::hasColumn($tabla, $col)) {
                return (float) DB::table($tabla)->sum($col);
            }
        }

        return (float) DB::table($tabla)->count();
    }

    private function contarRegistrosSeguros(string $tabla): int
    {
        return Schema::hasTable($tabla) ? (int) DB::table($tabla)->count() : 0;
    }

    private function obtenerRegistrosSeguros(string $tabla, string $prefijo, string $area, string $actividad, string $tipo, array $posiblesColumnas)
    {
        if (!Schema::hasTable($tabla)) {
            return collect();
        }

        $query = DB::table($tabla);
        if (Schema::hasColumn($tabla, 'id')) {
            $query->orderByDesc('id');
        } elseif (Schema::hasColumn($tabla, 'created_at')) {
            $query->orderByDesc('created_at');
        }

        $posiblesFechas = ['date', 'reception_date', 'entry_date', 'delivery_date', 'closing_date', 'created_at'];

        return $query->limit(100)->get()->map(function ($item) use ($prefijo, $area, $actividad, $tipo, $posiblesColumnas, $posiblesFechas) {
            $cantidad = 1;
            foreach ($posiblesColumnas as $col) {
                if (isset($item->$col) && is_numeric($item->$col)) {
                    $cantidad = (float) $item->$col;
                    break;
                }
            }

            $fechaEncontrada = null;
            foreach ($posiblesFechas as $campoFecha) {
                if (!empty($item->$campoFecha)) {
                    $fechaEncontrada = $item->$campoFecha;
                    break;
                }
            }

            try {
                $carbonFecha = $fechaEncontrada ? Carbon::parse($fechaEncontrada) : Carbon::now();
            } catch (\Throwable $e) {
                $carbonFecha = Carbon::now();
            }

            return [
                'lote'      => $prefijo . '-' . str_pad($item->id ?? 1, 3, '0', STR_PAD_LEFT),
                'area'      => $area,
                'actividad' => $actividad,
                'tipo'      => $tipo,
                'cantidad'  => $cantidad,
                'usuario'   => auth()->user()->name ?? 'Admin General',
                'fecha'     => $carbonFecha->format('Y-m-d'),
                'hora'      => $carbonFecha->format('H:i'),
            ];
        });
    }

    public function index()
    {
        $recepcionLbs  = $this->sumarColumnaSegura('lots_receptions', ['pounds_received', 'total_pounds', 'weight', 'pounds', 'quantity']);
        $pilonesLbs    = $this->sumarColumnaSegura('pilons', ['total_pounds', 'pounds', 'weight', 'initial_weight', 'quantity']);
        $despalilloLbs = $this->sumarColumnaSegura('destemming_preparations', ['delivered_pounds', 'total_pounds', 'pounds', 'weight', 'quantity']);
        $secaderoLbs   = $this->sumarColumnaSegura('drying_receptions', ['received_pounds', 'total_pounds', 'pounds', 'weight', 'quantity']);
        $pacasTotal    = $this->contarRegistrosSeguros('bale_packagings');

        $areasData = [
            'Recepción'  => ['actual' => $recepcionLbs,  'registros' => $this->contarRegistrosSeguros('lots_receptions'),         'unidad' => 'lbs',   'ruta' => route('receptions.menu')],
            'Pilones'    => ['actual' => $pilonesLbs,    'registros' => $this->contarRegistrosSeguros('pilons'),                  'unidad' => 'lbs',   'ruta' => route('pilons.menu')],
            'Despalillo' => ['actual' => $despalilloLbs, 'registros' => $this->contarRegistrosSeguros('destemming_preparations'), 'unidad' => 'lbs',   'ruta' => route('destemmings.menu')],
            'Secadero'   => ['actual' => $secaderoLbs,   'registros' => $this->contarRegistrosSeguros('drying_receptions'),       'unidad' => 'lbs',   'ruta' => route('dryings.menu')],
            'Pacas'      => ['actual' => $pacasTotal,    'registros' => $pacasTotal,                                               'unidad' => 'pacas', 'ruta' => route('bales.menu')],
        ];

        $totalLibrasPlanta = $recepcionLbs + $pilonesLbs + $despalilloLbs + $secaderoLbs;

        $movimientos = collect()
            ->merge($this->obtenerRegistrosSeguros('lots_receptions', 'LOT', 'Recepción', 'Recepción de lote en planta', 'Entrada', ['pounds_received', 'total_pounds', 'weight', 'pounds']))
            ->merge($this->obtenerRegistrosSeguros('pilons', 'PIL', 'Pilones', 'Control de pilón en fermentación', 'Control', ['total_pounds', 'pounds', 'weight']))
            ->merge($this->obtenerRegistrosSeguros('destemming_preparations', 'DES', 'Despalillo', 'Preparación / entrega de despalillo', 'Control', ['delivered_pounds', 'total_pounds', 'pounds', 'weight']))
            ->merge($this->obtenerRegistrosSeguros('drying_receptions', 'SEC', 'Secadero', 'Ingreso de lote a secadero/horno', 'Entrada', ['received_pounds', 'total_pounds', 'pounds', 'weight']))
            ->merge($this->obtenerRegistrosSeguros('bale_packagings', 'PAC', 'Pacas', 'Pacas preparadas para exportación', 'Salida', ['bales_count', 'quantity']))
            ->sortByDesc(fn($m) => $m['fecha'] . ' ' . $m['hora'])
            ->values();

        return view('dashboard', [
            'areasData'         => $areasData,
            'totalLibrasPlanta' => $totalLibrasPlanta,
            'pacasTotal'        => $pacasTotal,
            'movimientos'       => $movimientos,
        ]);
    }
}
