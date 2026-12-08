<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class PilonRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        $id = $this->currentRecordId();

        return [
            'number'        => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('pilons', 'number')->ignore($id)],
            'weight'        => ['required', 'numeric', 'min:10', 'max:99999999.99'],
            'assembly_date' => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'status'        => ['required', 'string', 'max:50', Rule::in(['En Proceso', 'En Fermentación', 'Finalizado', 'Cerrado'])],
        ];
    }

    public function messages(): array
    {
        return [
            'number.required'               => 'El código o número de pilón es obligatorio.',
            'number.min'                    => 'El número de pilón debe tener al menos 2 caracteres.',
            'number.max'                    => 'El número de pilón no puede superar los 50 caracteres.',
            'number.regex'                  => 'El número de pilón solo acepta mayúsculas, números y guiones (ej. PIL-2026-01).',
            'number.unique'                 => 'Ya existe otro pilón registrado con ese mismo número.',
            'weight.required'               => 'Debes ingresar el peso total del pilón.',
            'weight.numeric'                => 'El peso del pilón debe ser un número válido.',
            'weight.min'                    => 'El peso mínimo operativo de un pilón es de 10 libras.',
            'weight.max'                    => 'El peso del pilón supera el límite permitido.',
            'assembly_date.required'        => 'La fecha de armado del pilón es obligatoria.',
            'assembly_date.date'            => 'La fecha de armado no es válida.',
            'assembly_date.after_or_equal'  => 'La fecha de armado no puede ser anterior al año 2020.',
            'assembly_date.before_or_equal' => 'La fecha de armado no puede ser futura.',
            'status.required'               => 'Debes seleccionar el estado del pilón.',
            'status.in'                     => 'El estado seleccionado no es válido para un pilón.',
        ];
    }
}
