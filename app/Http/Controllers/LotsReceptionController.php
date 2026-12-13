<?php

namespace App\Http\Controllers;

use App\Http\Requests\LotsReceptionRequest;
use App\Models\Actividad;
use App\Models\LotsReception;
use App\Traits\ProtectsTraceabilityIntegrity;

class LotsReceptionController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $lotsReceptions = LotsReception::withCount(['lotsDetails', 'pilonOrigins'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('lots_receptions.index', [
            'lots_receptions' => $lotsReceptions,
            'lots_Receptions'  => $lotsReceptions,
        ]);
    }

    public function create()
    {
        return view('lots_receptions.create');
    }

    public function store(LotsReceptionRequest $request)
    {
        $lot = LotsReception::create($request->validated());

        Actividad::registrar(
            '1. Recepción',
            "Registró recepción de lote #{$lot->id} de {$lot->producer} ({$lot->pounds_received} lbs)."
        );

        return redirect()
            ->route('lots_receptions.index')
            ->with('success', 'Recepción de lote registrada correctamente.');
    }

    public function show(int|string $id)
    {
        $lot = LotsReception::with(['lotsDetails', 'pilonOrigins.pilon'])->findOrFail($id);

        return view('lots_receptions.show', [
            'lots_reception' => $lot,
            'lotsReception'  => $lot,
        ]);
    }

    public function edit(int|string $id)
    {
        $lot = LotsReception::findOrFail($id);

        return view('lots_receptions.edit', [
            'lots_reception' => $lot,
            'lotsReception'  => $lot,
        ]);
    }

    public function update(LotsReceptionRequest $request, int|string $id)
    {
        $lot = LotsReception::findOrFail($id);
        $lot->update($request->validated());

        Actividad::registrar(
            '1. Recepción',
            "Actualizó recepción de lote #{$lot->id} de {$lot->producer}."
        );

        return redirect()
            ->route('lots_receptions.index')
            ->with('success', 'Recepción de lote actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $lot = LotsReception::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($lot->id, [
            'lots_details'  => ['column' => 'lots_reception_id', 'label' => 'detalles de corte'],
            'pilon_origins' => ['column' => 'lots_reception_id', 'label' => 'aportes a pilones'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $info = "#{$lot->id} ({$lot->producer})";

        return $this->safeDelete(function () use ($lot, $info) {
            $lot->delete();
            Actividad::registrar('1. Recepción', "Eliminó la recepción de lote {$info}.");
        }, 'lots_receptions.index', 'Recepción de lote eliminada correctamente.');
    }
}