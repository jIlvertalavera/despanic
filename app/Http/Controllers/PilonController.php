<?php

namespace App\Http\Controllers;

use App\Http\Requests\PilonRequest;
use App\Models\Actividad;
use App\Models\Pilon;
use App\Traits\ProtectsTraceabilityIntegrity;

class PilonController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $pilons = Pilon::withCount(['temperatures', 'events', 'pilonOrigins'])
            ->orderByDesc('assembly_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('pilons.index', compact('pilons'));
    }

    public function create()
    {
        return view('pilons.create');
    }

    public function store(PilonRequest $request)
    {
        $pilon = Pilon::create($request->validated());

        Actividad::registrar(
            '2. Pilones',
            "Armó pilón {$pilon->number} con {$pilon->weight} lbs (estado: {$pilon->status})."
        );

        return redirect()
            ->route('pilons.index')
            ->with('success', 'Pilón registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $pilon = Pilon::with([
            'pilonOrigins.lotsReception',
            'temperatures' => fn ($q) => $q->orderByDesc('date_time'),
            'events'       => fn ($q) => $q->orderByDesc('date'),
        ])->findOrFail($id);

        return view('pilons.show', compact('pilon'));
    }

    public function edit(int|string $id)
    {
        $pilon = Pilon::findOrFail($id);

        return view('pilons.edit', compact('pilon'));
    }

    public function update(PilonRequest $request, int|string $id)
    {
        $pilon = Pilon::findOrFail($id);
        $pilon->update($request->validated());

        Actividad::registrar(
            '2. Pilones',
            "Actualizó pilón {$pilon->number} (estado: {$pilon->status})."
        );

        return redirect()
            ->route('pilons.index')
            ->with('success', 'Pilón actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $pilon = Pilon::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($pilon->id, [
            'pilon_origins'           => ['column' => 'pilon_id', 'label' => 'orígenes de lote'],
            'temperatures'            => ['column' => 'pilon_id', 'label' => 'lecturas de temperatura'],
            'events'                  => ['column' => 'pilon_id', 'label' => 'eventos de fermentación'],
            'destemming_preparations' => ['column' => 'pilon_id', 'label' => 'preparaciones de despalillo'],
            'vein_destemmings'        => ['column' => 'pilon_id', 'label' => 'pesajes de vena'],
            'destemming_deliveries'   => ['column' => 'pilon_id', 'label' => 'entregas de despalillo'],
            'destemming_drawers'      => ['column' => 'pilon_id', 'label' => 'cajones de despalillo'],
            'destemming_clousures'    => ['column' => 'pilon_id', 'label' => 'cierres de despalillo'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $numero = $pilon->number;

        return $this->safeDelete(function () use ($pilon, $numero) {
            $pilon->delete();
            Actividad::registrar('2. Pilones', "Eliminó el pilón {$numero}.");
        }, 'pilons.index', 'Pilón eliminado correctamente.');
    }
}
