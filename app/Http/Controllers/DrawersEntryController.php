<?php

namespace App\Http\Controllers;

use App\Http\Requests\DrawersEntryRequest;
use App\Models\Actividad;
use App\Models\DrawersEntry;
use App\Models\DryingReception;
use App\Models\TobaccoClass;
use App\Traits\ProtectsTraceabilityIntegrity;
use Illuminate\Support\Facades\Route;

class DrawersEntryController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    private function indexRoute(): string
    {
        return Route::has('drawers_entrys.index')
            ? 'drawers_entrys.index'
            : 'drawers_entries.index';
    }

    private function resolveView(string $name): string
    {
        return view()->exists("drawers_entrys.{$name}")
            ? "drawers_entrys.{$name}"
            : "drawers_entries.{$name}";
    }

    private function generateNextEntryNumber(): string
    {
        $max = 0;

        foreach (DrawersEntry::pluck('number') as $num) {
            if (preg_match('/(\d+)$/', (string) $num, $matches)) {
                $val = (int) $matches[1];
                if ($val > $max) {
                    $max = $val;
                }
            }
        }

        return 'ENT-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $entries = DrawersEntry::with(['tobaccoClass', 'dryingReception'])
            ->orderByDesc('date_registration')
            ->orderByDesc('id')
            ->paginate(15);

        return view($this->resolveView('index'), [
            'drawers_entrys'  => $entries,
            'drawers_entries' => $entries,
            'drawersEntries'  => $entries,
        ]);
    }

    public function create()
    {
        $tobaccoClasses   = TobaccoClass::orderBy('name')->get();
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();
        $nextNumber       = $this->generateNextEntryNumber();

        return view($this->resolveView('create'), [
            'tobacco_classes'   => $tobaccoClasses,
            'tobaccoClasses'    => $tobaccoClasses,
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
            'nextNumber'        => $nextNumber,
        ]);
    }

    public function store(DrawersEntryRequest $request)
    {
        $data = $request->validated();
        if (empty($data['number'])) {
            $data['number'] = $this->generateNextEntryNumber();
        }

        $entry = DrawersEntry::create($data);

        Actividad::registrar(
            '4. Secadero',
            "Registró entrada de cajón {$entry->number} ({$entry->weight_humedity} lbs húmedas) en recepción #{$entry->drying_reception_id}."
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', "Entrada de cajón {$entry->number} registrada correctamente.");
    }

    public function show(int|string $id)
    {
        $entry = DrawersEntry::with(['tobaccoClass', 'dryingReception'])->findOrFail($id);

        return view($this->resolveView('show'), [
            'drawers_entry' => $entry,
            'drawersEntry'  => $entry,
        ]);
    }

    public function edit(int|string $id)
    {
        $entry            = DrawersEntry::findOrFail($id);
        $tobaccoClasses   = TobaccoClass::orderBy('name')->get();
        $dryingReceptions = DryingReception::orderByDesc('date_income')->orderByDesc('id')->get();

        return view($this->resolveView('edit'), [
            'drawers_entry'     => $entry,
            'drawersEntry'      => $entry,
            'tobacco_classes'   => $tobaccoClasses,
            'tobaccoClasses'    => $tobaccoClasses,
            'drying_receptions' => $dryingReceptions,
            'dryingReceptions'  => $dryingReceptions,
        ]);
    }

    public function update(DrawersEntryRequest $request, int|string $id)
    {
        $entry = DrawersEntry::findOrFail($id);
        $entry->update($request->validated());

        Actividad::registrar(
            '4. Secadero',
            "Actualizó entrada de cajón {$entry->number} ({$entry->weight_humedity} lbs húmedas)."
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', "Entrada de cajón {$entry->number} actualizada correctamente.");
    }

    public function destroy(int|string $id)
    {
        $entry  = DrawersEntry::findOrFail($id);
        $numero = $entry->number;

        return $this->safeDelete(function () use ($entry, $numero) {
            $entry->delete();
            Actividad::registrar('4. Secadero', "Eliminó la entrada de cajón {$numero}.");
        }, $this->indexRoute(), 'Entrada de cajón eliminada correctamente.');
    }
}
