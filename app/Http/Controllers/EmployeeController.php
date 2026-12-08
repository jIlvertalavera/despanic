<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Actividad;
use App\Models\Employee;
use App\Traits\ProtectsTraceabilityIntegrity;

class EmployeeController extends Controller
{
    use ProtectsTraceabilityIntegrity;

    public function index()
    {
        $employees = Employee::orderBy('full_name')->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(EmployeeRequest $request)
    {
        $employee = Employee::create($request->validated());

        Actividad::registrar(
            'Administración',
            "Registró al empleado {$employee->employee_code} - {$employee->full_name}."
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado registrado correctamente.');
    }

    public function show(int|string $id)
    {
        $employee = Employee::findOrFail($id);

        return view('employees.show', compact('employee'));
    }

    public function edit(int|string $id)
    {
        $employee = Employee::findOrFail($id);

        return view('employees.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, int|string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->validated());

        Actividad::registrar(
            'Administración',
            "Actualizó datos del empleado {$employee->employee_code} - {$employee->full_name}."
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    public function destroy(int|string $id)
    {
        $employee = Employee::findOrFail($id);
        $nombre   = "{$employee->employee_code} - {$employee->full_name}";

        return $this->safeDelete(function () use ($employee, $nombre) {
            $employee->delete();
            Actividad::registrar('Administración', "Eliminó al empleado {$nombre}.");
        }, 'employees.index', 'Empleado eliminado correctamente.');
    }
}
