<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class EmployeeRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        $id = $this->currentRecordId();

        return [
            'employee_code' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('employees', 'employee_code')->ignore($id)],
            'full_name'     => ['required', 'string', 'min:5', 'max:150', 'regex:/^[\pL\s\.\-]+$/u'],
            'job_position'  => ['required', 'string', 'min:3', 'max:100'],
            'state'         => ['required', 'string', 'max:20', Rule::in(['Activo', 'Inactivo'])],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_code.required' => 'El código del empleado es obligatorio.',
            'employee_code.min'      => 'El código debe tener al menos 3 caracteres.',
            'employee_code.max'      => 'El código no puede superar los 50 caracteres.',
            'employee_code.regex'    => 'El código solo acepta letras mayúsculas, números y guiones (ej. EMP-001).',
            'employee_code.unique'   => 'Este código de empleado ya está asignado a otro colaborador.',
            'full_name.required'     => 'El nombre completo del empleado es obligatorio.',
            'full_name.min'          => 'Ingresa nombre y apellido completos (mínimo 5 caracteres).',
            'full_name.max'          => 'El nombre completo no puede superar los 150 caracteres.',
            'full_name.regex'        => 'El nombre completo solo puede contener letras y espacios.',
            'job_position.required'  => 'El cargo o puesto laboral es obligatorio.',
            'job_position.min'       => 'El cargo debe tener al menos 3 caracteres.',
            'job_position.max'       => 'El cargo no puede superar los 100 caracteres.',
            'state.required'         => 'Debes seleccionar el estado del empleado.',
            'state.in'               => 'El estado del empleado solo puede ser Activo o Inactivo.',
        ];
    }
}
