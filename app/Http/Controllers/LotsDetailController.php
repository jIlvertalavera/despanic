<?php

namespace App\Http\Controllers;

use App\Http\Requests\LotsDetailRequest;
use App\Models\Actividad;
use App\Models\LotsDetail;
use App\Models\LotsReception;
use App\Traits\ProtectsTraceabilityIntegrity;

class LotsDetailController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $lotsDetails = LotsDetail::with('lotsReception')
            ->orderByDesc('id')
            ->paginate(15);

        return view('lots_details.index', [
            'lots_details' => $lotsDetails,
            'lotsDetails'  => $lotsDetails,
        ]);
    }

    public function create()
    {
        $lotsReceptions = LotsReception::orderByDesc('date')->orderByDesc('id')->get();

        return view('lots_details.create', [
            'lots_receptions' => $lotsReceptions,
            'lotsReceptions'  => $lotsReceptions,
        ]);
    }

    public function store(LotsDetailRequest $request)
    {
        $detail = LotsDetail::create($request->validated());

        Actividad::registrar(
            '1. Recepción',
            "Registró detalle {$detail->cut_number} ({$detail->pounds} lbs, {$detail->quality}) en lote #{$detail->lots_reception_id}."
        );

        return redirect()
            ->route('lots_details.index')
            ->with('success', 'Detalle de lote registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $detail = LotsDetail::with('lotsReception')->findOrFail($id);

        return view('lots_details.show', [
            'lots_detail' => $detail,
            'lotsDetail'  => $detail,
        ]);
    }

    public function edit(int|string $id)
    {
        $detail         = LotsDetail::findOrFail($id);
        $lotsReceptions = LotsReception::orderByDesc('date')->orderByDesc('id')->get();

        return view('lots_details.edit', [
            'lots_detail'     => $detail,
            'lotsDetail'      => $detail,
            'lots_receptions' => $lotsReceptions,
            'lotsReceptions'  => $lotsReceptions,
        ]);
    }

    public function update(LotsDetailRequest $request, int|string $id)
    {
        $detail = LotsDetail::findOrFail($id);
        $detail->update($request->validated());

        Actividad::registrar(
            '1. Recepción',
            "Actualizó detalle #{$detail->id} ({$detail->cut_number}) del lote #{$detail->lots_reception_id}."
        );

        return redirect()
            ->route('lots_details.index')
            ->with('success', 'Detalle de lote actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $detail = LotsDetail::findOrFail($id);
        $info   = "#{$detail->id} ({$detail->cut_number})";

        return $this->safeDelete(function () use ($detail, $info) {
            $detail->delete();
            Actividad::registrar('1. Recepción', "Eliminó el detalle de lote {$info}.");
        }, 'lots_details.index', 'Detalle de lote eliminado correctamente.');
    }
}
