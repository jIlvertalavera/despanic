<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestemmingDrawerRequest;
use App\Models\Actividad;
use App\Models\DestemmingDrawer;
use App\Models\Pilon;
use App\Models\TobaccoClass;
use App\Traits\ProtectsTraceabilityIntegrity;

class DestemmingDrawerController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    private function generateNextDrawerNumber(): string
    {
        $max = 0;

        foreach (DestemmingDrawer::pluck('number') as $num) {
            if (preg_match('/(\d+)$/', (string) $num, $matches)) {
                $val = (int) $matches[1];
                if ($val > $max) {
                    $max = $val;
                }
            }
        }

        return 'CAJ-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $drawers = DestemmingDrawer::with(['pilon', 'tobaccoClass'])
            ->orderByDesc('collection_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('destemming_drawers.index', [
            'destemming_drawers' => $drawers,
            'destemmingDrawers'  => $drawers,
            'drawers'            => $drawers,
        ]);
    }

    public function create()
    {
        $pilons         = Pilon::orderByDesc('assembly_date')->get();
        $tobaccoClasses = TobaccoClass::orderBy('name')->get();
        $nextNumber     = $this->generateNextDrawerNumber();

        return view('destemming_drawers.create', [
            'pilons'          => $pilons,
            'tobacco_classes' => $tobaccoClasses,
            'tobaccoClasses'  => $tobaccoClasses,
            'nextNumber'      => $nextNumber,
            'siguienteNumero' => $nextNumber,
        ]);
    }

    public function store(DestemmingDrawerRequest $request)
    {
        $data = $request->validated();
        if (empty($data['number'])) {
            $data['number'] = $this->generateNextDrawerNumber();
        }

        $drawer = DestemmingDrawer::create($data);
        $drawer->load(['pilon', 'tobaccoClass']);

        $pilonNum = $drawer->pilon?->number ?? "#{$drawer->pilon_id}";

        Actividad::registrar(
            '3. Despalillo',
            "Registró cajón {$drawer->number} del pilón {$pilonNum} ({$drawer->pounds_tripe} lbs de tripa)."
        );

        return redirect()
            ->route('destemming_drawers.index')
            ->with('success', "Cajón {$drawer->number} registrado correctamente.");
    }

    public function show(int|string $id)
    {
        $drawer = DestemmingDrawer::with(['pilon', 'tobaccoClass'])->findOrFail($id);

        return view('destemming_drawers.show', [
            'destemming_drawer' => $drawer,
            'destemmingDrawer'  => $drawer,
            'drawer'            => $drawer,
        ]);
    }

    public function edit(int|string $id)
    {
        $drawer         = DestemmingDrawer::findOrFail($id);
        $pilons         = Pilon::orderByDesc('assembly_date')->get();
        $tobaccoClasses = TobaccoClass::orderBy('name')->get();

        return view('destemming_drawers.edit', [
            'destemming_drawer' => $drawer,
            'destemmingDrawer'  => $drawer,
            'drawer'            => $drawer,
            'pilons'            => $pilons,
            'tobacco_classes'   => $tobaccoClasses,
            'tobaccoClasses'    => $tobaccoClasses,
        ]);
    }

    public function update(DestemmingDrawerRequest $request, int|string $id)
    {
        $drawer = DestemmingDrawer::findOrFail($id);
        $drawer->update($request->validated());

        Actividad::registrar(
            '3. Despalillo',
            "Actualizó cajón {$drawer->number} ({$drawer->pounds_tripe} lbs de tripa)."
        );

        return redirect()
            ->route('destemming_drawers.index')
            ->with('success', "Cajón {$drawer->number} actualizado correctamente.");
    }

    public function destroy(int|string $id)
    {
        $drawer = DestemmingDrawer::findOrFail($id);
        $numero = $drawer->number;

        return $this->safeDelete(function () use ($drawer, $numero) {
            $drawer->delete();
            Actividad::registrar('3. Despalillo', "Eliminó el cajón {$numero}.");
        }, 'destemming_drawers.index', 'Cajón eliminado correctamente.');
    }
}
