<?php

namespace App\Http\Controllers;

use App\Http\Requests\BalePackagingRequest;
use App\Models\Actividad;
use App\Models\BaleDrying;
use App\Models\BalePackaging;
use App\Traits\ProtectsTraceabilityIntegrity;

class BalePackagingController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $balePackagings = BalePackaging::with('baleDrying.tobaccoClass')
            ->orderByDesc('packing_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('bale_packagings.index', [
            'bale_packagings' => $balePackagings,
            'balePackagings'  => $balePackagings,
        ]);
    }

    public function create()
    {
        $baleDryings = BaleDrying::with('tobaccoClass')
            ->orderByDesc('packaging_date')
            ->orderByDesc('id')
            ->get();

        return view('bale_packagings.create', [
            'bale_dryings' => $baleDryings,
            'baleDryings'  => $baleDryings,
        ]);
    }

    public function store(BalePackagingRequest $request)
    {
        $packaging = BalePackaging::create($request->validated());

        Actividad::registrar(
            '5. Pacas',
            "Empacó paca {$packaging->bale_number} ({$packaging->class_name}, {$packaging->net_weight} lbs, Estado: {$packaging->status_bale})."
        );

        return redirect()
            ->route('bale_packagings.index')
            ->with('success', "Paca {$packaging->bale_number} empacada correctamente.");
    }

    public function show(int|string $id)
    {
        $packaging = BalePackaging::with('baleDrying.tobaccoClass')->findOrFail($id);

        return view('bale_packagings.show', [
            'bale_packaging' => $packaging,
            'balePackaging'  => $packaging,
        ]);
    }

    public function edit(int|string $id)
    {
        $packaging   = BalePackaging::findOrFail($id);
        $baleDryings = BaleDrying::with('tobaccoClass')
            ->orderByDesc('packaging_date')
            ->orderByDesc('id')
            ->get();

        return view('bale_packagings.edit', [
            'bale_packaging' => $packaging,
            'balePackaging'  => $packaging,
            'bale_dryings'   => $baleDryings,
            'baleDryings'    => $baleDryings,
        ]);
    }

    public function update(BalePackagingRequest $request, int|string $id)
    {
        $packaging = BalePackaging::findOrFail($id);
        $packaging->update($request->validated());

        Actividad::registrar(
            '5. Pacas',
            "Actualizó empaque de paca {$packaging->bale_number} (Estado: {$packaging->status_bale})."
        );

        return redirect()
            ->route('bale_packagings.index')
            ->with('success', "Paca {$packaging->bale_number} actualizada correctamente.");
    }

    public function destroy(int|string $id)
    {
        $packaging = BalePackaging::findOrFail($id);
        $numero    = $packaging->bale_number;

        return $this->safeDelete(function () use ($packaging, $numero) {
            $packaging->delete();
            Actividad::registrar('5. Pacas', "Eliminó el empaque de paca {$numero}.");
        }, 'bale_packagings.index', 'Empaque de paca eliminado correctamente.');
    }
}
