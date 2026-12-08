<?php

namespace App\Http\Controllers;

use App\Http\Requests\DetailedDestemmingRequest;
use App\Models\Actividad;
use App\Models\DestemmingDelivery;
use App\Models\DetailedDestemming;
use App\Models\TobaccoClass;
use App\Traits\ProtectsTraceabilityIntegrity;

class DetailedDestemmingController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $detailedDestemmings = DetailedDestemming::with(['destemmingDelivery.pilon', 'tobaccoClass'])
            ->orderByDesc('registration_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('detailed_destemmings.index', [
            'detailed_destemmings' => $detailedDestemmings,
            'detailedDestemmings'  => $detailedDestemmings,
        ]);
    }

    public function create()
    {
        $deliveries     = DestemmingDelivery::with(['pilon', 'destemmingPreparation'])
            ->orderByDesc('delivery_date')
            ->orderByDesc('id')
            ->get();
        $tobaccoClasses = TobaccoClass::orderBy('name')->get();

        return view('detailed_destemmings.create', [
            'destemming_deliverys'  => $deliveries,
            'destemming_deliveries' => $deliveries,
            'destemmingDeliveries'  => $deliveries,
            'tobacco_classes'       => $tobaccoClasses,
            'tobaccoClasses'        => $tobaccoClasses,
        ]);
    }

    public function store(DetailedDestemmingRequest $request)
    {
        $detailed = DetailedDestemming::create($request->validated());
        $detailed->load('tobaccoClass');

        $clase = $detailed->tobaccoClass?->name ?? "Clase #{$detailed->tobacco_classes_id}";

        Actividad::registrar(
            '3. Despalillo',
            "Registró despalillo detallado #{$detailed->id} ({$clase}: {$detailed->pounds_tripe} lbs tripa, {$detailed->pounds_sting} lbs picadura)."
        );

        return redirect()
            ->route('detailed_destemmings.index')
            ->with('success', 'Despalillo detallado registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $detailed = DetailedDestemming::with(['destemmingDelivery.pilon', 'tobaccoClass'])->findOrFail($id);

        return view('detailed_destemmings.show', [
            'detailed_destemming' => $detailed,
            'detailedDestemming'  => $detailed,
        ]);
    }

    public function edit(int|string $id)
    {
        $detailed       = DetailedDestemming::findOrFail($id);
        $deliveries     = DestemmingDelivery::with(['pilon', 'destemmingPreparation'])
            ->orderByDesc('delivery_date')
            ->orderByDesc('id')
            ->get();
        $tobaccoClasses = TobaccoClass::orderBy('name')->get();

        return view('detailed_destemmings.edit', [
            'detailed_destemming'   => $detailed,
            'detailedDestemming'    => $detailed,
            'destemming_deliverys'  => $deliveries,
            'destemming_deliveries' => $deliveries,
            'destemmingDeliveries'  => $deliveries,
            'tobacco_classes'       => $tobaccoClasses,
            'tobaccoClasses'        => $tobaccoClasses,
        ]);
    }

    public function update(DetailedDestemmingRequest $request, int|string $id)
    {
        $detailed = DetailedDestemming::findOrFail($id);
        $detailed->update($request->validated());

        Actividad::registrar(
            '3. Despalillo',
            "Actualizó despalillo detallado #{$detailed->id} ({$detailed->pounds_tripe} lbs tripa, {$detailed->pounds_sting} lbs picadura)."
        );

        return redirect()
            ->route('detailed_destemmings.index')
            ->with('success', 'Despalillo detallado actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $detailed = DetailedDestemming::findOrFail($id);
        $info     = "#{$detailed->id}";

        return $this->safeDelete(function () use ($detailed, $info) {
            $detailed->delete();
            Actividad::registrar('3. Despalillo', "Eliminó el despalillo detallado {$info}.");
        }, 'detailed_destemmings.index', 'Despalillo detallado eliminado correctamente.');
    }
}
