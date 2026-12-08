<?php

namespace App\Http\Controllers;

use App\Http\Requests\OvenHornoRequest;
use App\Models\Actividad;
use App\Models\DryingReception;
use App\Models\OvenHorno;
use App\Traits\ProtectsTraceabilityIntegrity;

class OvenHornoController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $ovenHornos = OvenHorno::with('dryingReception')
            ->orderByDesc('id')
            ->paginate(15);

        return view('oven_hornos.index', [
            'oven_hornos' => $ovenHornos,
            'ovenHornos'  => $ovenHornos,
        ]);
    }

    public function create()
    {
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();

        return view('oven_hornos.create', [
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
        ]);
    }

    public function store(OvenHornoRequest $request)
    {
        $oven = OvenHorno::create($request->validated());

        $temp = $oven->average_temperature !== null ? "{$oven->average_temperature} °F" : 'sin temperatura';

        Actividad::registrar(
            '4. Secadero',
            "Registró control de horno #{$oven->id} para recepción #{$oven->drying_reception_id} ({$temp})."
        );

        return redirect()
            ->route('oven_hornos.index')
            ->with('success', 'Registro de horno guardado correctamente.');
    }

    public function show(int|string $id)
    {
        $oven = OvenHorno::with('dryingReception')->findOrFail($id);

        return view('oven_hornos.show', [
            'oven_horno' => $oven,
            'ovenHorno'  => $oven,
        ]);
    }

    public function edit(int|string $id)
    {
        $oven             = OvenHorno::findOrFail($id);
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();

        return view('oven_hornos.edit', [
            'oven_horno'        => $oven,
            'ovenHorno'         => $oven,
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
        ]);
    }

    public function update(OvenHornoRequest $request, int|string $id)
    {
        $oven = OvenHorno::findOrFail($id);
        $oven->update($request->validated());

        Actividad::registrar(
            '4. Secadero',
            "Actualizó control de horno #{$oven->id} (Recepción #{$oven->drying_reception_id})."
        );

        return redirect()
            ->route('oven_hornos.index')
            ->with('success', 'Registro de horno actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $oven = OvenHorno::findOrFail($id);
        $info = "#{$oven->id}";

        return $this->safeDelete(function () use ($oven, $info) {
            $oven->delete();
            Actividad::registrar('4. Secadero', "Eliminó el registro de horno {$info}.");
        }, 'oven_hornos.index', 'Registro de horno eliminado correctamente.');
    }
}
