<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestemmingDeliveryRequest;
use App\Models\Actividad;
use App\Models\DestemmingDelivery;
use App\Models\DestemmingPreparation;
use App\Models\Pilon;
use App\Traits\ProtectsTraceabilityIntegrity;
use Illuminate\Support\Facades\Route;

class DestemmingDeliveryController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    private function indexRoute(): string
    {
        return Route::has('destemming_deliverys.index')
            ? 'destemming_deliverys.index'
            : 'destemming_deliveries.index';
    }

    private function resolveView(string $name): string
    {
        return view()->exists("destemming_deliverys.{$name}")
            ? "destemming_deliverys.{$name}"
            : "destemming_deliveries.{$name}";
    }

    public function index()
    {
        $deliveries = DestemmingDelivery::with(['pilon', 'destemmingPreparation'])
            ->withCount('detailedDestemmings')
            ->orderByDesc('delivery_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view($this->resolveView('index'), [
            'destemming_deliverys'  => $deliveries,
            'destemming_deliveries' => $deliveries,
            'destemmingDeliveries'  => $deliveries,
            'deliveries'            => $deliveries,
        ]);
    }

    public function create()
    {
        $pilons       = Pilon::orderByDesc('assembly_date')->get();
        $preparations = DestemmingPreparation::with('pilon')
            ->orderByDesc('wet_date')
            ->orderByDesc('id')
            ->get();

        return view($this->resolveView('create'), [
            'pilons'                  => $pilons,
            'destemming_preparations' => $preparations,
            'destemmingPreparations'  => $preparations,
            'preparations'            => $preparations,
        ]);
    }

    public function store(DestemmingDeliveryRequest $request)
    {
        $delivery = DestemmingDelivery::create($request->validated());
        $delivery->load('pilon');

        $pilonNum = $delivery->pilon?->number ?? "#{$delivery->pilon_id}";

        Actividad::registrar(
            '3. Despalillo',
            "Registró entrega base #{$delivery->id} del pilón {$pilonNum} ({$delivery->bags_delivered} sacos entregados)."
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Entrega de despalillo registrada correctamente.');
    }

    public function show(int|string $id)
    {
        $delivery = DestemmingDelivery::with([
            'pilon',
            'destemmingPreparation',
            'detailedDestemmings.tobaccoClass',
        ])->findOrFail($id);

        return view($this->resolveView('show'), [
            'destemming_delivery' => $delivery,
            'destemmingDelivery'  => $delivery,
            'delivery'            => $delivery,
        ]);
    }

    public function edit(int|string $id)
    {
        $delivery     = DestemmingDelivery::findOrFail($id);
        $pilons       = Pilon::orderByDesc('assembly_date')->get();
        $preparations = DestemmingPreparation::with('pilon')
            ->orderByDesc('wet_date')
            ->orderByDesc('id')
            ->get();

        return view($this->resolveView('edit'), [
            'destemming_delivery'     => $delivery,
            'destemmingDelivery'      => $delivery,
            'delivery'                => $delivery,
            'pilons'                  => $pilons,
            'destemming_preparations' => $preparations,
            'destemmingPreparations'  => $preparations,
            'preparations'            => $preparations,
        ]);
    }

    public function update(DestemmingDeliveryRequest $request, int|string $id)
    {
        $delivery = DestemmingDelivery::findOrFail($id);
        $delivery->update($request->validated());

        Actividad::registrar(
            '3. Despalillo',
            "Actualizó entrega base #{$delivery->id} ({$delivery->bags_delivered} sacos)."
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Entrega de despalillo actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $delivery = DestemmingDelivery::findOrFail($id);

        $bloqueo = $this->blockIfHasDependencies($delivery->id, [
            'detailed_destemmings' => ['column' => 'destemming_delivery_id', 'label' => 'registros de despalillo detallado'],
        ]);

        if ($bloqueo) {
            return back()->with('error', $bloqueo);
        }

        $info = "#{$delivery->id}";

        return $this->safeDelete(function () use ($delivery, $info) {
            $delivery->delete();
            Actividad::registrar('3. Despalillo', "Eliminó la entrega de despalillo {$info}.");
        }, $this->indexRoute(), 'Entrega de despalillo eliminada correctamente.');
    }
}
