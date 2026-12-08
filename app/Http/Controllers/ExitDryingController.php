<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExitDryingRequest;
use App\Models\Actividad;
use App\Models\DryingReception;
use App\Models\ExitDrying;
use App\Models\TobaccoClass;
use App\Traits\ProtectsTraceabilityIntegrity;

class ExitDryingController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $exitDryings = ExitDrying::with(['dryingReception', 'tobaccoClass'])
            ->orderByDesc('pickup_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('exit_dryings.index', [
            'exit_dryings' => $exitDryings,
            'exitDryings'  => $exitDryings,
        ]);
    }

    public function create()
    {
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();
        $tobaccoClasses   = TobaccoClass::orderBy('name')->get();

        return view('exit_dryings.create', [
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
            'tobacco_classes'   => $tobaccoClasses,
            'tobaccoClasses'    => $tobaccoClasses,
        ]);
    }

    public function store(ExitDryingRequest $request)
    {
        $exit = ExitDrying::create($request->validated());
        $exit->load('tobaccoClass');

        $clase = $exit->tobaccoClass?->name ?? "Clase #{$exit->tobacco_classes_id}";
        $merma = $exit->merma_porcentaje;

        Actividad::registrar(
            '4. Secadero',
            "Registró salida de secado #{$exit->id} ({$clase}: {$exit->weight_dry_exit} lbs secas, merma {$merma}%, {$exit->quantity_bale} pacas)."
        );

        $flashType = $merma > 25 ? 'warning' : 'success';
        $flashMsg  = $merma > 25
            ? "Salida registrada con merma alta ({$merma}%). Revisar humedad y curva de secado."
            : 'Salida de secado registrada correctamente.';

        return redirect()
            ->route('exit_dryings.index')
            ->with($flashType, $flashMsg);
    }

    public function show(int|string $id)
    {
        $exit = ExitDrying::with(['dryingReception', 'tobaccoClass'])->findOrFail($id);

        return view('exit_dryings.show', [
            'exit_drying' => $exit,
            'exitDrying'  => $exit,
        ]);
    }

    public function edit(int|string $id)
    {
        $exit             = ExitDrying::findOrFail($id);
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();
        $tobaccoClasses   = TobaccoClass::orderBy('name')->get();

        return view('exit_dryings.edit', [
            'exit_drying'       => $exit,
            'exitDrying'        => $exit,
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
            'tobacco_classes'   => $tobaccoClasses,
            'tobaccoClasses'    => $tobaccoClasses,
        ]);
    }

    public function update(ExitDryingRequest $request, int|string $id)
    {
        $exit = ExitDrying::findOrFail($id);
        $exit->update($request->validated());

        Actividad::registrar(
            '4. Secadero',
            "Actualizó salida de secado #{$exit->id} ({$exit->weight_dry_exit} lbs secas, merma {$exit->merma_porcentaje}%)."
        );

        return redirect()
            ->route('exit_dryings.index')
            ->with('success', 'Salida de secado actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $exit = ExitDrying::findOrFail($id);
        $info = "#{$exit->id} ({$exit->weight_dry_exit} lbs)";

        return $this->safeDelete(function () use ($exit, $info) {
            $exit->delete();
            Actividad::registrar('4. Secadero', "Eliminó la salida de secado {$info}.");
        }, 'exit_dryings.index', 'Salida de secado eliminada correctamente.');
    }
}
