<?php

namespace App\Http\Controllers;

use App\Http\Requests\DryingReceptionRequest;
use App\Models\Actividad;
use App\Models\DestemmingClousure;
use App\Models\DryingReception;
use App\Traits\ProtectsTraceabilityIntegrity;

class DryingReceptionController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $dryingReceptions = DryingReception::with('destemmingClousure.pilon')
            ->withCount(['drawersEntries', 'ovenHornos', 'exitDryings', 'dryingClosures'])
            ->orderByDesc('date_income')
            ->orderByDesc('id')
            ->paginate(15);

        return view('drying_receptions.index', [
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
        ]);
    }

    public function create()
    {
        $closures = DestemmingClousure::with('pilon')
            ->orderByDesc('date_clousure')
            ->orderByDesc('id')
            ->get();

        return view('drying_receptions.create', [
            'destemming_clousures' => $closures,
            'destemming_closures'  => $closures,
            'destemmingClousures'  => $closures,
            'destemmingClosures'   => $closures,
        ]);
    }

    public function store(DryingReceptionRequest $request)
    {
        $reception = DryingReception::create($request->validated());

        Actividad::registrar(
            '4. Secadero',
            "Registró recepción de secado #{$reception->id} (Gold: {$reception->weigth_gold} lbs, Húmedo: {$reception->weight_damp} lbs, Estado: {$reception->status})."
        );

        return redirect()
            ->route('drying_receptions.index')
            ->with('success', 'Recepción de secado registrada correctamente.');
    }

    public function show(int|string $id)
    {
        $reception = DryingReception::with([
            'destemmingClousure.pilon',
            'drawersEntries.tobaccoClass',
            'ovenHornos',
            'exitDryings.tobaccoClass',
            'dryingClosures',
        ])->findOrFail($id);

        return view('drying_receptions.show', [
            'drying_reception' => $reception,
            'dryingReception'  => $reception,
        ]);
    }

    public function edit(int|string $id)
    {
        $reception = DryingReception::findOrFail($id);
        $closures  = DestemmingClousure::with('pilon')
            ->orderByDesc('date_clousure')
            ->orderByDesc('id')
            ->get();

        return view('drying_receptions.edit', [
            'drying_reception'     => $reception,
            'dryingReception'      => $reception,
            'destemming_clousures' => $closures,
            'destemming_closures'  => $closures,
            'destemmingClousures'  => $closures,
            'destemmingClosures'   => $closures,
        ]);
    }

    public function update(DryingReceptionRequest $request, int|string $id)
    {
        $reception = DryingReception::findOrFail($id);
        $reception->update($request->validated());

        Actividad::registrar(
            '4. Secadero',
            "Actualizó recepción de secado #{$reception->id} (Estado: {$reception->status})."
        );

        return redirect()
            ->route('drying_receptions.index')
            ->with('success', 'Recepción de secado actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $reception = DryingReception::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($reception->id, [
            'drawers_entries'   => ['column' => 'drying_reception_id', 'label' => 'entradas de cajones'],
            'oven_hornos'       => ['column' => 'drying_reception_id', 'label' => 'ciclos de horno'],
            'exit_dryings'      => ['column' => 'drying_reception_id', 'label' => 'salidas de secado'],
            'drying_closures'   => ['column' => 'drying_reception_id', 'label' => 'cierres de secadero'],
            'bale_compositions' => ['column' => 'drying_reception_id', 'label' => 'composiciones de pacas'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $info = "#{$reception->id}";

        return $this->safeDelete(function () use ($reception, $info) {
            $reception->delete();
            Actividad::registrar('4. Secadero', "Eliminó la recepción de secado {$info}.");
        }, 'drying_receptions.index', 'Recepción de secado eliminada correctamente.');
    }
}
