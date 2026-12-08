<?php

namespace App\Http\Controllers;

use App\Http\Requests\BaleCompositionRequest;
use App\Models\Actividad;
use App\Models\BaleComposition;
use App\Models\BaleDrying;
use App\Models\DryingReception;
use App\Traits\ProtectsTraceabilityIntegrity;

class BaleCompositionController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $baleCompositions = BaleComposition::with(['dryingReception', 'baleDrying.tobaccoClass'])
            ->orderByDesc('id')
            ->paginate(15);

        return view('bale_compositions.index', [
            'bale_compositions' => $baleCompositions,
            'baleCompositions'  => $baleCompositions,
        ]);
    }

    public function create()
    {
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();
        $baleDryings      = BaleDrying::with('tobaccoClass')->orderByDesc('packaging_date')->orderByDesc('id')->get();

        return view('bale_compositions.create', [
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
            'bale_dryings'      => $baleDryings,
            'baleDryings'       => $baleDryings,
        ]);
    }

    public function store(BaleCompositionRequest $request)
    {
        $composition = BaleComposition::create($request->validated());
        $composition->load('baleDrying');

        $codigo = $composition->baleDrying?->bale_code ?? "#{$composition->bale_drying_id}";

        Actividad::registrar(
            '5. Pacas',
            "Registró composición #{$composition->id} para paca {$codigo} ({$composition->pounds_contributed} lbs aportadas, {$composition->remant} lbs remanente)."
        );

        return redirect()
            ->route('bale_compositions.index')
            ->with('success', 'Composición de paca registrada correctamente.');
    }

    public function show(int|string $id)
    {
        $composition = BaleComposition::with(['dryingReception', 'baleDrying.tobaccoClass'])->findOrFail($id);

        return view('bale_compositions.show', [
            'bale_composition' => $composition,
            'baleComposition'  => $composition,
        ]);
    }

    public function edit(int|string $id)
    {
        $composition      = BaleComposition::findOrFail($id);
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();
        $baleDryings      = BaleDrying::with('tobaccoClass')->orderByDesc('packaging_date')->orderByDesc('id')->get();

        return view('bale_compositions.edit', [
            'bale_composition'  => $composition,
            'baleComposition'   => $composition,
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
            'bale_dryings'      => $baleDryings,
            'baleDryings'       => $baleDryings,
        ]);
    }

    public function update(BaleCompositionRequest $request, int|string $id)
    {
        $composition = BaleComposition::findOrFail($id);
        $composition->update($request->validated());

        Actividad::registrar(
            '5. Pacas',
            "Actualizó composición de paca #{$composition->id} ({$composition->pounds_contributed} lbs aportadas)."
        );

        return redirect()
            ->route('bale_compositions.index')
            ->with('success', 'Composición de paca actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $composition = BaleComposition::findOrFail($id);
        $info        = "#{$composition->id}";

        return $this->safeDelete(function () use ($composition, $info) {
            $composition->delete();
            Actividad::registrar('5. Pacas', "Eliminó la composición de paca {$info}.");
        }, 'bale_compositions.index', 'Composición de paca eliminada correctamente.');
    }
}
