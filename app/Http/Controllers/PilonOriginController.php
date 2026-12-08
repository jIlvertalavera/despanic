<?php

namespace App\Http\Controllers;

use App\Http\Requests\PilonOriginRequest;
use App\Models\Actividad;
use App\Models\LotsReception;
use App\Models\Pilon;
use App\Models\PilonOrigin;
use App\Traits\ProtectsTraceabilityIntegrity;

class PilonOriginController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $pilonOrigins = PilonOrigin::with(['lotsReception', 'pilon'])
            ->orderByDesc('id')
            ->paginate(15);

        return view('pilon_origins.index', [
            'pilon_origins' => $pilonOrigins,
            'pilonOrigins'  => $pilonOrigins,
        ]);
    }

    public function create()
    {
        $lotsReceptions = LotsReception::orderByDesc('date')->get();
        $pilons         = Pilon::orderByDesc('assembly_date')->get();

        return view('pilon_origins.create', [
            'lots_receptions' => $lotsReceptions,
            'lotsReceptions'  => $lotsReceptions,
            'pilons'          => $pilons,
        ]);
    }

    public function store(PilonOriginRequest $request)
    {
        $origin = PilonOrigin::create($request->validated());
        $origin->load(['pilon', 'lotsReception']);

        Actividad::registrar(
            '2. Pilones',
            "Asignó {$origin->pounds_contributed} lbs del lote #{$origin->lots_reception_id} al pilón {$origin->pilon?->number}."
        );

        return redirect()
            ->route('pilon_origins.index')
            ->with('success', 'Origen de pilón registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $origin = PilonOrigin::with(['lotsReception', 'pilon'])->findOrFail($id);

        return view('pilon_origins.show', [
            'pilon_origin' => $origin,
            'pilonOrigin'  => $origin,
        ]);
    }

    public function edit(int|string $id)
    {
        $origin         = PilonOrigin::findOrFail($id);
        $lotsReceptions = LotsReception::orderByDesc('date')->get();
        $pilons         = Pilon::orderByDesc('assembly_date')->get();

        return view('pilon_origins.edit', [
            'pilon_origin'    => $origin,
            'pilonOrigin'     => $origin,
            'lots_receptions' => $lotsReceptions,
            'lotsReceptions'  => $lotsReceptions,
            'pilons'          => $pilons,
        ]);
    }

    public function update(PilonOriginRequest $request, int|string $id)
    {
        $origin = PilonOrigin::findOrFail($id);
        $origin->update($request->validated());

        Actividad::registrar(
            '2. Pilones',
            "Actualizó origen de pilón #{$origin->id} ({$origin->pounds_contributed} lbs)."
        );

        return redirect()
            ->route('pilon_origins.index')
            ->with('success', 'Origen de pilón actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $origin = PilonOrigin::findOrFail($id);
        $info   = "#{$origin->id}";

        return $this->safeDelete(function () use ($origin, $info) {
            $origin->delete();
            Actividad::registrar('2. Pilones', "Eliminó el origen de pilón {$info}.");
        }, 'pilon_origins.index', 'Origen de pilón eliminado correctamente.');
    }
}
