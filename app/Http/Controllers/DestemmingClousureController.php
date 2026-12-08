<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestemmingClousureRequest;
use App\Models\Actividad;
use App\Models\DestemmingClousure;
use App\Models\Pilon;
use App\Traits\ProtectsTraceabilityIntegrity;
use Illuminate\Support\Facades\Route;

class DestemmingClousureController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    private function indexRoute(): string
    {
        return Route::has('destemming_closures.index')
            ? 'destemming_closures.index'
            : 'destemming_clousures.index';
    }

    private function resolveView(string $name): string
    {
        return view()->exists("destemming_closures.{$name}")
            ? "destemming_closures.{$name}"
            : "destemming_clousures.{$name}";
    }

    public function index()
    {
        $closures = DestemmingClousure::with('pilon')
            ->withCount('dryingReceptions')
            ->orderByDesc('date_clousure')
            ->orderByDesc('id')
            ->paginate(15);

        return view($this->resolveView('index'), [
            'destemming_closures'  => $closures,
            'destemming_clousures' => $closures,
            'destemmingClosures'   => $closures,
            'destemmingClousures'  => $closures,
            'closures'             => $closures,
        ]);
    }

    public function create()
    {
        $pilons = Pilon::orderByDesc('assembly_date')->get();

        return view($this->resolveView('create'), compact('pilons'));
    }

    public function store(DestemmingClousureRequest $request)
    {
        $closure = DestemmingClousure::create($request->validated());
        $closure->load('pilon');

        $pilonNum = $closure->pilon?->number ?? "#{$closure->pilon_id}";

        Actividad::registrar(
            '3. Despalillo',
            "Registró cierre de despalillo #{$closure->id} del pilón {$pilonNum} (Gold: {$closure->peso_gold} lbs, Vena: {$closure->total_vein} lbs)."
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Cierre de despalillo registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $closure = DestemmingClousure::with(['pilon', 'dryingReceptions'])->findOrFail($id);

        return view($this->resolveView('show'), [
            'destemming_closure'  => $closure,
            'destemming_clousure' => $closure,
            'destemmingClosure'   => $closure,
            'destemmingClousure'  => $closure,
            'closure'             => $closure,
        ]);
    }

    public function edit(int|string $id)
    {
        $closure = DestemmingClousure::findOrFail($id);
        $pilons  = Pilon::orderByDesc('assembly_date')->get();

        return view($this->resolveView('edit'), [
            'destemming_closure'  => $closure,
            'destemming_clousure' => $closure,
            'destemmingClosure'   => $closure,
            'destemmingClousure'  => $closure,
            'closure'             => $closure,
            'pilons'              => $pilons,
        ]);
    }

    public function update(DestemmingClousureRequest $request, int|string $id)
    {
        $closure = DestemmingClousure::findOrFail($id);
        $closure->update($request->validated());

        Actividad::registrar(
            '3. Despalillo',
            "Actualizó cierre de despalillo #{$closure->id} (Gold: {$closure->peso_gold} lbs)."
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Cierre de despalillo actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $closure = DestemmingClousure::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($closure->id, [
            'drying_receptions' => ['column' => 'destemming_clousure_id', 'label' => 'recepciones en secadero'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $info = "#{$closure->id}";

        return $this->safeDelete(function () use ($closure, $info) {
            $closure->delete();
            Actividad::registrar('3. Despalillo', "Eliminó el cierre de despalillo {$info}.");
        }, $this->indexRoute(), 'Cierre de despalillo eliminado correctamente.');
    }
}
