<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pilon;
use App\Http\Requests\PilonRequest;

class PilonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pilons = Pilon::orderByDesc("id")->paginate(10);
        return view("pilons.index", compact("pilons"));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
    {
        $pilon = new Pilon();
        $ultimoId = Pilon::max('id') ?? 0;
        $pilon->number = 'P-' . str_pad($ultimoId + 1, 3, '0', STR_PAD_LEFT);

        return view('pilons.create', compact('pilon'));
    }

    public function store(PilonRequest $request)
    {
        $datos = $request->validated();

        if (empty($datos['number'])) {
            $ultimoId = Pilon::max('id') ?? 0;
            $datos['number'] = 'P-' . str_pad($ultimoId + 1, 3, '0', STR_PAD_LEFT);
        }

        Pilon::create($datos);

        return redirect()->route('pilons.index')->with('success', 'Pilón registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pilon = Pilon::findOrFail($id);
        return view("pilons.show", compact("pilon"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pilon = Pilon::findOrFail($id);
        return view("pilons.edit", compact("pilon"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PilonRequest $request, Pilon $pilon)
    {
        $pilon->update($request->validated());
        return redirect()->route("pilons.index")->with("success", "El pilón se ha actualizado correctamente.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pilon = Pilon::findOrFail($id);
        $pilon->delete();
        return redirect()->route("pilons.index")->with("success", "El pilón se ha eliminado correctamente.");
    }
}
