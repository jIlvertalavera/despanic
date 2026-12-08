<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Actividad;
use App\Models\Event;
use App\Models\Pilon;
use App\Traits\ProtectsTraceabilityIntegrity;

class EventController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $events = Event::with('pilon')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        $pilons = Pilon::orderByDesc('assembly_date')->get();

        return view('events.create', compact('pilons'));
    }

    public function store(EventRequest $request)
    {
        $event = Event::create($request->validated());
        $event->load('pilon');

        $pilonNum = $event->pilon?->number ?? "#{$event->pilon_id}";

        Actividad::registrar(
            '2. Pilones',
            "Registró evento '{$event->type}' en pilón {$pilonNum}."
        );

        return redirect()
            ->route('events.index')
            ->with('success', 'Evento de pilón registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $event = Event::with('pilon')->findOrFail($id);

        return view('events.show', compact('event'));
    }

    public function edit(int|string $id)
    {
        $event  = Event::findOrFail($id);
        $pilons = Pilon::orderByDesc('assembly_date')->get();

        return view('events.edit', compact('event', 'pilons'));
    }

    public function update(EventRequest $request, int|string $id)
    {
        $event = Event::findOrFail($id);
        $event->update($request->validated());

        Actividad::registrar(
            '2. Pilones',
            "Actualizó evento #{$event->id} ('{$event->type}')."
        );

        return redirect()
            ->route('events.index')
            ->with('success', 'Evento de pilón actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $event = Event::findOrFail($id);
        $info  = "#{$event->id} ({$event->type})";

        return $this->safeDelete(function () use ($event, $info) {
            $event->delete();
            Actividad::registrar('2. Pilones', "Eliminó el evento {$info}.");
        }, 'events.index', 'Evento eliminado correctamente.');
    }
}
