<?php

namespace App\Http\Controllers;

use App\Http\Requests\TobaccoClassRequest;
use App\Models\Actividad;
use App\Models\TobaccoClass;
use App\Traits\ProtectsTraceabilityIntegrity;

class TobaccoClassController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $tobaccoClasses = TobaccoClass::orderBy('name')->paginate(15);

        return view('tobacco_classes.index', [
            'tobacco_classes' => $tobaccoClasses,
            'tobaccoClasses'  => $tobaccoClasses,
        ]);
    }

    public function create()
    {
        return view('tobacco_classes.create');
    }

    public function store(TobaccoClassRequest $request)
    {
        $tobaccoClass = TobaccoClass::create($request->validated());

        Actividad::registrar(
            'Administración',
            "Registró la clase de tabaco {$tobaccoClass->code} - {$tobaccoClass->name}."
        );

        return redirect()
            ->route('tobacco_classes.index')
            ->with('success', 'Clase de tabaco registrada correctamente.');
    }

    public function show(int|string $id)
    {
        $tobaccoClass = TobaccoClass::findOrFail($id);

        return view('tobacco_classes.show', [
            'tobacco_class' => $tobaccoClass,
            'tobaccoClass'  => $tobaccoClass,
        ]);
    }

    public function edit(int|string $id)
    {
        $tobaccoClass = TobaccoClass::findOrFail($id);

        return view('tobacco_classes.edit', [
            'tobacco_class' => $tobaccoClass,
            'tobaccoClass'  => $tobaccoClass,
        ]);
    }

    public function update(TobaccoClassRequest $request, int|string $id)
    {
        $tobaccoClass = TobaccoClass::findOrFail($id);
        $tobaccoClass->update($request->validated());

        Actividad::registrar(
            'Administración',
            "Actualizó la clase de tabaco {$tobaccoClass->code} - {$tobaccoClass->name}."
        );

        return redirect()
            ->route('tobacco_classes.index')
            ->with('success', 'Clase de tabaco actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $tobaccoClass = TobaccoClass::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($tobaccoClass->id, [
            'detailed_destemmings' => ['column' => 'tobacco_classes_id', 'label' => 'despalillos detallados'],
            'destemming_drawers'   => ['column' => 'tobacco_classes_id', 'label' => 'cajones de despalillo'],
            'drawers_entries'      => ['column' => 'tobacco_classes_id', 'label' => 'entradas de cajones a secadero'],
            'exit_dryings'         => ['column' => 'tobacco_classes_id', 'label' => 'salidas de secado'],
            'bale_dryings'         => ['column' => 'tobacco_classes_id', 'label' => 'pacas de secado'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $codigo = $tobaccoClass->code;

        return $this->safeDelete(function () use ($tobaccoClass, $codigo) {
            $tobaccoClass->delete();
            Actividad::registrar('Administración', "Eliminó la clase de tabaco {$codigo}.");
        }, 'tobacco_classes.index', 'Clase de tabaco eliminada correctamente.');
    }
}
