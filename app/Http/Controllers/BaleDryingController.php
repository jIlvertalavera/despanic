<?php

namespace App\Http\Controllers;

use App\Http\Requests\BaleDryingRequest;
use App\Models\Actividad;
use App\Models\BaleDrying;
use App\Models\TobaccoClass;
use App\Traits\ProtectsTraceabilityIntegrity;

class BaleDryingController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $baleDryings = BaleDrying::with('tobaccoClass')
            ->withCount(['baleCompositions', 'balePackagings'])
            ->orderByDesc('packaging_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('bale_dryings.index', [
            'bale_dryings' => $baleDryings,
            'baleDryings'  => $baleDryings,
        ]);
    }

    public function create()
    {
        $tobaccoClasses = TobaccoClass::orderBy('name')->get();

        return view('bale_dryings.create', [
            'tobacco_classes' => $tobaccoClasses,
            'tobaccoClasses'  => $tobaccoClasses,
        ]);
    }

    public function store(BaleDryingRequest $request)
    {
        $baleDrying = BaleDrying::create($request->validated());
        $baleDrying->load('tobaccoClass');

        $clase = $baleDrying->tobaccoClass?->name ?? "Clase #{$baleDrying->tobacco_classes_id}";

        Actividad::registrar(
            '5. Pacas',
            "Registró paca desde secado {$baleDrying->bale_code} ({$clase}, {$baleDrying->net_weight} lbs)."
        );

        return redirect()
            ->route('bale_dryings.index')
            ->with('success', "Paca {$baleDrying->bale_code} registrada correctamente.");
    }

    public function show(int|string $id)
    {
        $baleDrying = BaleDrying::with([
            'tobaccoClass',
            'baleCompositions.dryingReception',
            'balePackagings',
        ])->findOrFail($id);

        return view('bale_dryings.show', [
            'bale_drying' => $baleDrying,
            'baleDrying'  => $baleDrying,
        ]);
    }

    public function edit(int|string $id)
    {
        $baleDrying     = BaleDrying::findOrFail($id);
        $tobaccoClasses = TobaccoClass::orderBy('name')->get();

        return view('bale_dryings.edit', [
            'bale_drying'     => $baleDrying,
            'baleDrying'      => $baleDrying,
            'tobacco_classes' => $tobaccoClasses,
            'tobaccoClasses'  => $tobaccoClasses,
        ]);
    }

    public function update(BaleDryingRequest $request, int|string $id)
    {
        $baleDrying = BaleDrying::findOrFail($id);
        $baleDrying->update($request->validated());

        Actividad::registrar(
            '5. Pacas',
            "Actualizó paca de secado {$baleDrying->bale_code} ({$baleDrying->net_weight} lbs)."
        );

        return redirect()
            ->route('bale_dryings.index')
            ->with('success', "Paca {$baleDrying->bale_code} actualizada correctamente.");
    }

    public function destroy(int|string $id)
    {
        $baleDrying = BaleDrying::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($baleDrying->id, [
            'bale_compositions' => ['column' => 'bale_drying_id', 'label' => 'composiciones de paca'],
            'bale_packagings'   => ['column' => 'bale_drying_id', 'label' => 'empaques finales de paca'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $codigo = $baleDrying->bale_code;

        return $this->safeDelete(function () use ($baleDrying, $codigo) {
            $baleDrying->delete();
            Actividad::registrar('5. Pacas', "Eliminó la paca de secado {$codigo}.");
        }, 'bale_dryings.index', 'Paca de secado eliminada correctamente.');
    }
}
