<?php

namespace App\Http\Controllers;

use App\Http\Requests\DryingClosureRequest;
use App\Models\Actividad;
use App\Models\DryingClosure;
use App\Models\DryingReception;
use App\Traits\ProtectsTraceabilityIntegrity;

class DryingClosureController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $dryingClosures = DryingClosure::with('dryingReception')
            ->orderByDesc('date_cloused')
            ->orderByDesc('id')
            ->paginate(15);

        return view('drying_closures.index', [
            'drying_closures' => $dryingClosures,
            'dryingClosures'  => $dryingClosures,
        ]);
    }

    public function create()
    {
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();

        return view('drying_closures.create', [
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
        ]);
    }

    public function store(DryingClosureRequest $request)
    {
        $closure = DryingClosure::create($request->validated());

        Actividad::registrar(
            '4. Secadero',
            "Registró cierre de secadero #{$closure->id} para recepción #{$closure->drying_reception_id} ({$closure->weight_dry} lbs secas, merma {$closure->percentage_loss}%)."
        );

        return redirect()
            ->route('drying_closures.index')
            ->with('success', 'Cierre de secadero registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $closure = DryingClosure::with('dryingReception')->findOrFail($id);

        return view('drying_closures.show', [
            'drying_closure' => $closure,
            'dryingClosure'  => $closure,
        ]);
    }

    public function edit(int|string $id)
    {
        $closure          = DryingClosure::findOrFail($id);
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();

        return view('drying_closures.edit', [
            'drying_closure'    => $closure,
            'dryingClosure'     => $closure,
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
        ]);
    }

    public function update(DryingClosureRequest $request, int|string $id)
    {
        $closure = DryingClosure::findOrFail($id);
        $closure->update($request->validated());

        Actividad::registrar(
            '4. Secadero',
            "Actualizó cierre de secadero #{$closure->id} (Estado: {$closure->final_status})."
        );

        return redirect()
            ->route('drying_closures.index')
            ->with('success', 'Cierre de secadero actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $closure = DryingClosure::findOrFail($id);
        $info    = "#{$closure->id}";

        return $this->safeDelete(function () use ($closure, $info) {
            $closure->delete();
            Actividad::registrar('4. Secadero', "Eliminó el cierre de secadero {$info}.");
        }, 'drying_closures.index', 'Cierre de secadero eliminado correctamente.');
    }
}
