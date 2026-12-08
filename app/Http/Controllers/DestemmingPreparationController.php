<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestemmingPreparationRequest;
use App\Models\Actividad;
use App\Models\DestemmingPreparation;
use App\Models\Pilon;
use App\Traits\ProtectsTraceabilityIntegrity;

class DestemmingPreparationController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $preparations = DestemmingPreparation::with('pilon')
            ->withCount('destemmingDeliveries')
            ->orderByDesc('wet_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('destemming_preparations.index', [
            'destemming_preparations' => $preparations,
            'destemmingPreparations'  => $preparations,
            'preparations'            => $preparations,
        ]);
    }

    public function create()
    {
        $pilons = Pilon::orderByDesc('assembly_date')->get();

        return view('destemming_preparations.create', compact('pilons'));
    }

    public function store(DestemmingPreparationRequest $request)
    {
        $preparation = DestemmingPreparation::create($request->validated());
        $preparation->load('pilon');

        $pilonNum = $preparation->pilon?->number ?? "#{$preparation->pilon_id}";

        Actividad::registrar(
            '3. Despalillo',
            "Registró preparación de despalillo #{$preparation->id} del pilón {$pilonNum} ({$preparation->bag_quantity} sacos, {$preparation->pound_entry} lbs)."
        );

        return redirect()
            ->route('destemming_preparations.index')
            ->with('success', 'Preparación de despalillo registrada correctamente.');
    }

    public function show(int|string $id)
    {
        $preparation = DestemmingPreparation::with(['pilon', 'destemmingDeliveries'])->findOrFail($id);

        return view('destemming_preparations.show', [
            'destemming_preparation' => $preparation,
            'destemmingPreparation'  => $preparation,
            'preparation'            => $preparation,
        ]);
    }

    public function edit(int|string $id)
    {
        $preparation = DestemmingPreparation::findOrFail($id);
        $pilons      = Pilon::orderByDesc('assembly_date')->get();

        return view('destemming_preparations.edit', [
            'destemming_preparation' => $preparation,
            'destemmingPreparation'  => $preparation,
            'preparation'            => $preparation,
            'pilons'                 => $pilons,
        ]);
    }

    public function update(DestemmingPreparationRequest $request, int|string $id)
    {
        $preparation = DestemmingPreparation::findOrFail($id);
        $preparation->update($request->validated());

        Actividad::registrar(
            '3. Despalillo',
            "Actualizó preparación de despalillo #{$preparation->id} ({$preparation->bag_quantity} sacos, {$preparation->pound_entry} lbs)."
        );

        return redirect()
            ->route('destemming_preparations.index')
            ->with('success', 'Preparación de despalillo actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $preparation = DestemmingPreparation::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($preparation->id, [
            'destemming_deliveries' => ['column' => 'destemming_preparation_id', 'label' => 'entregas a despalillo'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $info = "#{$preparation->id}";

        return $this->safeDelete(function () use ($preparation, $info) {
            $preparation->delete();
            Actividad::registrar('3. Despalillo', "Eliminó la preparación de despalillo {$info}.");
        }, 'destemming_preparations.index', 'Preparación de despalillo eliminada correctamente.');
    }
}
