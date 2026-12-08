<?php

namespace App\Http\Controllers;

use App\Http\Requests\VeinDestemmingRequest;
use App\Models\Actividad;
use App\Models\Pilon;
use App\Models\VeinDestemming;
use App\Traits\ProtectsTraceabilityIntegrity;

class VeinDestemmingController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $veinDestemmings = VeinDestemming::with('pilon')
            ->orderByDesc('date_weighing')
            ->orderByDesc('id')
            ->paginate(15);

        return view('vein_destemmings.index', [
            'vein_destemmings' => $veinDestemmings,
            'veinDestemmings'  => $veinDestemmings,
        ]);
    }

    public function create()
    {
        $pilons = Pilon::orderByDesc('assembly_date')->get();

        return view('vein_destemmings.create', compact('pilons'));
    }

    public function store(VeinDestemmingRequest $request)
    {
        $vein = VeinDestemming::create($request->validated());
        $vein->load('pilon');

        $pilonNum = $vein->pilon?->number ?? "#{$vein->pilon_id}";

        Actividad::registrar(
            '3. Despalillo',
            "Registró pesaje de vena #{$vein->id} del pilón {$pilonNum} ({$vein->amount_bags} sacos, {$vein->total_pounds} lbs)."
        );

        return redirect()
            ->route('vein_destemmings.index')
            ->with('success', 'Registro de vena guardado correctamente.');
    }

    public function show(int|string $id)
    {
        $vein = VeinDestemming::with('pilon')->findOrFail($id);

        return view('vein_destemmings.show', [
            'vein_destemming' => $vein,
            'veinDestemming'  => $vein,
        ]);
    }

    public function edit(int|string $id)
    {
        $vein   = VeinDestemming::findOrFail($id);
        $pilons = Pilon::orderByDesc('assembly_date')->get();

        return view('vein_destemmings.edit', [
            'vein_destemming' => $vein,
            'veinDestemming'  => $vein,
            'pilons'          => $pilons,
        ]);
    }

    public function update(VeinDestemmingRequest $request, int|string $id)
    {
        $vein = VeinDestemming::findOrFail($id);
        $vein->update($request->validated());

        Actividad::registrar(
            '3. Despalillo',
            "Actualizó registro de vena #{$vein->id} ({$vein->amount_bags} sacos, {$vein->total_pounds} lbs)."
        );

        return redirect()
            ->route('vein_destemmings.index')
            ->with('success', 'Registro de vena actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $vein = VeinDestemming::findOrFail($id);
        $info = "#{$vein->id} ({$vein->total_pounds} lbs)";

        return $this->safeDelete(function () use ($vein, $info) {
            $vein->delete();
            Actividad::registrar('3. Despalillo', "Eliminó el registro de vena {$info}.");
        }, 'vein_destemmings.index', 'Registro de vena eliminado correctamente.');
    }
}
