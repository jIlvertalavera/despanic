<?php

namespace App\Http\Controllers;

use App\Http\Requests\TemperatureRequest;
use App\Models\Actividad;
use App\Models\Pilon;
use App\Models\Temperature;
use App\Traits\ProtectsTraceabilityIntegrity;

class TemperatureController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $temperatures = Temperature::with('pilon')
            ->orderByDesc('date_time')
            ->orderByDesc('id')
            ->paginate(15);

        return view('temperatures.index', compact('temperatures'));
    }

    public function create()
    {
        $pilons = Pilon::orderByDesc('assembly_date')->get();

        return view('temperatures.create', compact('pilons'));
    }

    public function store(TemperatureRequest $request)
    {
        $temperature = Temperature::create($request->validated());
        $temperature->load('pilon');

        $pilonNum = $temperature->pilon?->number ?? "#{$temperature->pilon_id}";

        Actividad::registrar(
            '2. Pilones',
            "Registró lectura de {$temperature->temperature_fahrenheit} °F en pilón {$pilonNum}."
        );

        $flashType = (float) $temperature->temperature_fahrenheit >= 130 ? 'warning' : 'success';
        $flashMsg  = (float) $temperature->temperature_fahrenheit >= 130
            ? "Lectura registrada ({$temperature->temperature_fahrenheit} °F). Alerta térmica: supera 130 °F, se recomienda programar viraje."
            : 'Lectura de temperatura registrada correctamente.';

        return redirect()
            ->route('temperatures.index')
            ->with($flashType, $flashMsg);
    }

    public function show(int|string $id)
    {
        $temperature = Temperature::with('pilon')->findOrFail($id);

        return view('temperatures.show', compact('temperature'));
    }

    public function edit(int|string $id)
    {
        $temperature = Temperature::findOrFail($id);
        $pilons      = Pilon::orderByDesc('assembly_date')->get();

        return view('temperatures.edit', compact('temperature', 'pilons'));
    }

    public function update(TemperatureRequest $request, int|string $id)
    {
        $temperature = Temperature::findOrFail($id);
        $temperature->update($request->validated());

        Actividad::registrar(
            '2. Pilones',
            "Actualizó lectura de temperatura #{$temperature->id} a {$temperature->temperature_fahrenheit} °F."
        );

        return redirect()
            ->route('temperatures.index')
            ->with('success', 'Lectura de temperatura actualizada correctamente.');
    }

    public function destroy(int|string $id)
    {
        $temperature = Temperature::findOrFail($id);
        $info        = "#{$temperature->id} ({$temperature->temperature_fahrenheit} °F)";

        return $this->safeDelete(function () use ($temperature, $info) {
            $temperature->delete();
            Actividad::registrar('2. Pilones', "Eliminó lectura de temperatura {$info}.");
        }, 'temperatures.index', 'Lectura de temperatura eliminada correctamente.');
    }
}
