<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class BaleDryingRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        $id = $this->currentRecordId();

        return [
            'bale_code'          => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('bale_dryings', 'bale_code')->ignore($id)],
            'net_weight'         => ['required', 'numeric', 'min:10', 'max:500'],
            'packaging_date'     => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'tobacco_classes_id' => ['required', 'integer', 'exists:tobacco_classes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'bale_code.required'             => 'El código de paca de secado es obligatorio.',
            'bale_code.min'                  => 'El código debe tener al menos 3 caracteres.',
            'bale_code.max'                  => 'El código no puede superar los 50 caracteres.',
            'bale_code.regex'                => 'El código solo acepta letras mayúsculas, números y guiones (ej. BD-2026-001).',
            'bale_code.unique'               => 'Ya existe una paca registrada con este código.',
            'net_weight.required'            => 'Debes ingresar el peso neto de la paca.',
            'net_weight.numeric'             => 'El peso neto debe ser un número válido.',
            'net_weight.min'                 => 'El peso neto mínimo por paca es de 10 libras.',
            'net_weight.max'                 => 'El peso neto de una paca no puede superar las 500 libras.',
            'packaging_date.required'        => 'La fecha de empaque es obligatoria.',
            'packaging_date.date'            => 'La fecha de empaque no es válida.',
            'packaging_date.after_or_equal'  => 'La fecha de empaque no puede ser anterior al año 2020.',
            'packaging_date.before_or_equal' => 'La fecha de empaque no puede ser futura.',
            'tobacco_classes_id.required'    => 'Debes seleccionar la clase de tabaco.',
            'tobacco_classes_id.exists'      => 'La clase de tabaco seleccionada no existe.',
        ];
    }
}
